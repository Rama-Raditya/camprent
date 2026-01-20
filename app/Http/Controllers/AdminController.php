<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Dashboard statistics
        $totalUsers = User::where('role', 'user')->count();
        $totalEquipments = DB::table('equipments')->sum('stock');
        $activeRentals = Rental::whereIn('status', ['paid', 'ready_for_pickup', 'on_rent'])->count();
        $completedRentals = Rental::where('status', 'completed')->count();
        
        // Recent rentals
        $recentRentals = Rental::with(['user', 'equipment'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Monthly revenue (completed rentals)
        $monthlyRevenue = Rental::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalEquipments',
            'activeRentals',
            'completedRentals',
            'recentRentals',
            'monthlyRevenue'
        ));
    }
    
    // Category management
    public function categoriesIndex()
    {
        $categories = Category::withCount('equipments')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }
    
    public function categoriesCreate()
    {
        return view('admin.categories.create');
    }
    
    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);
        
        $category = Category::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
        ]);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }
    
    public function categoriesEdit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }
    
    public function categoriesUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);
        
        $category->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
        ]);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }
    
    public function categoriesDestroy(Category $category)
    {
        $category->delete();
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
    
    // User management
    public function usersIndex()
    {
        $users = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('admin.users.index', compact('users'));
    }
    
    public function usersShow(User $user)
    {
        $user->load(['rentals' => function ($query) {
            $query->with('equipment')->orderBy('created_at', 'desc');
        }]);
        
        return view('admin.users.show', compact('user'));
    }
    
    public function verifyKtp(User $user)
    {
        $user->update(['ktp_verified' => true]);
        
        return redirect()->back()
            ->with('success', 'KTP verified successfully.');
    }
    
    public function rejectKtp(User $user)
    {
        // Delete KTP image
        if ($user->ktp_image) {
            Storage::delete('public/ktp/' . $user->ktp_image);
        }
        
        $user->update([
            'ktp_image' => null,
            'ktp_verified' => false,
        ]);
        
        return redirect()->back()
            ->with('success', 'KTP rejected and removed.');
    }
}