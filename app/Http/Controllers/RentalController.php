<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Rental;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    protected $midtransService;
    
    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }
    
    public function index()
    {
        $rentals = Rental::with(['equipment', 'payments'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('rentals.index', compact('rentals'));
    }
    
    public function create(Request $request, Equipment $equipment)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $quantity = $request->input('quantity', 1);
        
        if (!$startDate || !$endDate) {
            return redirect()->route('equipments.show', $equipment)
                ->with('error', 'Please select rental dates.');
        }
        
        // Check if equipment is available for the selected dates
        if (!$equipment->isAvailableForDates($startDate, $endDate, $quantity)) {
            return redirect()->route('equipments.show', $equipment)
                ->with('error', 'Equipment is not available for the selected dates or quantity.');
        }
        
        $days = now()->parse($startDate)->diffInDays(now()->parse($endDate)) + 1;
        $totalPrice = $equipment->price_per_day * $days * $quantity;
        $securityDeposit = $totalPrice * 0.3; // 30% of total price
        
        return view('rentals.create', compact(
            'equipment',
            'startDate',
            'endDate',
            'quantity',
            'days',
            'totalPrice',
            'securityDeposit'
        ));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        $equipment = Equipment::findOrFail($request->equipment_id);
        
        // Check if equipment is available for the selected dates
        if (!$equipment->isAvailableForDates($request->start_date, $request->end_date, $request->quantity)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Equipment is not available for the selected dates or quantity.');
        }
        
        // Check if user has uploaded KTP
        if (!Auth::user()->ktp_image) {
            return redirect()->route('profile.edit')
                ->with('error', 'Please upload your KTP before making a rental.');
        }
        
        DB::beginTransaction();
        
        try {
            $days = now()->parse($request->start_date)->diffInDays(now()->parse($request->end_date)) + 1;
            $totalPrice = $equipment->price_per_day * $days * $request->quantity;
            $securityDeposit = $totalPrice * 0.3; // 30% of total price
            
            $rental = Rental::create([
                'user_id' => Auth::id(),
                'equipment_id' => $request->equipment_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'quantity' => $request->quantity,
                'total_price' => $totalPrice,
                'security_deposit' => $securityDeposit,
                'notes' => $request->notes,
            ]);
            
            // Create payment record for the rental fee
            $payment = Payment::create([
                'rental_id' => $rental->id,
                'payment_type' => 'payment',
                'amount' => $totalPrice,
                'payment_method' => 'midtrans',
                'status' => 'pending',
            ]);
            
            // Create payment record for the security deposit
            $depositPayment = Payment::create([
                'rental_id' => $rental->id,
                'payment_type' => 'deposit',
                'amount' => $securityDeposit,
                'payment_method' => 'midtrans',
                'status' => 'pending',
            ]);
            
            DB::commit();
            
            return redirect()->route('rentals.payment', $rental->id)
                ->with('success', 'Rental created successfully. Please complete the payment.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create rental. Please try again.');
        }
    }
    
    public function payment(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }
        
        $pendingPayments = $rental->payments()->where('status', 'pending')->get();
        
        if ($pendingPayments->isEmpty()) {
            return redirect()->route('rentals.show', $rental)
                ->with('info', 'All payments have been completed.');
        }
        
        return view('rentals.payment', compact('rental', 'pendingPayments'));
    }
    
    public function processPayment(Rental $rental, Request $request)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }
        
        $paymentType = $request->input('payment_type');
        $payment = $rental->payments()->where('payment_type', $paymentType)->where('status', 'pending')->firstOrFail();
        
        // Prepare data for Midtrans
        $orderId = 'RENTAL-' . $rental->id . '-' . $paymentType . '-' . time();
        $customerDetails = [
            'first_name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
        ];
        
        $itemDetails = [
            [
                'id' => $rental->equipment->id,
                'price' => $payment->amount,
                'quantity' => 1,
                'name' => $paymentType === 'payment' 
                    ? 'Rental Fee: ' . $rental->equipment->name 
                    : 'Security Deposit: ' . $rental->equipment->name,
            ],
        ];
        
        // Create payment with Midtrans
        $midtransResponse = $this->midtransService->createPayment(
            $orderId,
            $payment->amount,
            $customerDetails,
            $itemDetails
        );
        
        // Update payment with transaction details
        $payment->update([
            'transaction_id' => $orderId,
            'payment_details' => $midtransResponse,
        ]);
        
        // Redirect to Midtrans payment page
        return redirect($midtransResponse['redirect_url']);
    }
    
    public function paymentCallback(Request $request)
    {
        // This would handle the callback from Midtrans
        // In a real implementation, you would verify the signature and update the payment status
        
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $transactionStatus = $request->input('transaction_status');
        
        // Extract rental ID and payment type from order ID
        $parts = explode('-', $orderId);
        $rentalId = $parts[1];
        $paymentType = $parts[2];
        
        $payment = Payment::where('transaction_id', $orderId)->firstOrFail();
        
        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            $payment->status = 'success';
            $payment->paid_at = now();
            $payment->save();
            
            // Update rental status
            $rental = $payment->rental;
            
            if ($paymentType === 'payment') {
                $rental->status = 'paid';
            } elseif ($paymentType === 'deposit') {
                if ($rental->status === 'paid') {
                    $rental->status = 'ready_for_pickup';
                }
            }
            
            $rental->save();
            
            return redirect()->route('rentals.show', $rental)
                ->with('success', 'Payment successful!');
        } else {
            $payment->status = 'failed';
            $payment->save();
            
            return redirect()->route('rentals.payment', $payment->rental)
                ->with('error', 'Payment failed. Please try again.');
        }
    }
    
    public function show(Rental $rental)
    {
        if ($rental->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        
        $rental->load(['equipment', 'payments', 'user']);
        
        return view('rentals.show', compact('rental'));
    }
    
    public function cancel(Rental $rental)
    {
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }
        
        if (!$rental->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'This rental cannot be cancelled.');
        }
        
        $rental->status = 'cancelled';
        $rental->save();
        
        // Cancel all pending payments
        $rental->payments()->where('status', 'pending')->update(['status' => 'failed']);
        
        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Rental cancelled successfully.');
    }
    
    // Admin methods
    public function adminIndex()
    {
        $rentals = Rental::with(['equipment', 'user', 'payments'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('admin.rentals.index', compact('rentals'));
    }
    
    public function updateStatus(Request $request, Rental $rental)
    {
        $request->validate([
            'status' => 'required|in:paid,ready_for_pickup,on_rent,returned,completed',
            'return_date' => 'required_if:status,returned|date',
            'condition_notes' => 'nullable|string',
        ]);
        
        $rental->status = $request->status;
        
        if ($request->status === 'returned') {
            $rental->return_date = $request->return_date;
            $rental->calculateFine();
            
            // Create fine payment if applicable
            if ($rental->fine > 0) {
                Payment::create([
                    'rental_id' => $rental->id,
                    'payment_type' => 'fine',
                    'amount' => $rental->fine,
                    'payment_method' => 'cash',
                    'status' => 'pending',
                ]);
            }
            
            // Refund security deposit (in a real implementation, this would process the refund)
            $depositPayment = $rental->payments()->where('payment_type', 'deposit')->first();
            if ($depositPayment && $depositPayment->status === 'success') {
                // In a real implementation, you would process the refund through Midtrans
                // For now, we'll just mark it as refunded
                $depositPayment->update([
                    'status' => 'refunded',
                    'payment_details' => array_merge($depositPayment->payment_details ?? [], [
                        'refunded_at' => now()->toISOString(),
                        'refund_amount' => $depositPayment->amount,
                    ]),
                ]);
            }
        }
        
        $rental->save();
        
        return redirect()->route('admin.rentals.show', $rental)
            ->with('success', 'Rental status updated successfully.');
    }
    
    public function processFinePayment(Rental $rental)
    {
        $finePayment = $rental->payments()->where('payment_type', 'fine')->where('status', 'pending')->firstOrFail();
        
        $finePayment->status = 'success';
        $finePayment->paid_at = now();
        $finePayment->save();
        
        $rental->status = 'completed';
        $rental->save();
        
        return redirect()->route('admin.rentals.show', $rental)
            ->with('success', 'Fine payment processed successfully.');
    }
}