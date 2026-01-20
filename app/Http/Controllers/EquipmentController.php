<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Equipment::with('category')->where('is_available', true);
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $equipments = $query->paginate(12);
        
        return view('equipments.index', compact('equipments', 'categories'));
    }
    
    public function show(Equipment $equipment)
    {
        $relatedEquipments = Equipment::where('category_id', $equipment->category_id)
            ->where('id', '!=', $equipment->id)
            ->where('is_available', true)
            ->limit(4)
            ->get();
            
        return view('equipments.show', compact('equipment', 'relatedEquipments'));
    }
    
    // Admin methods
    public function adminIndex()
    {
        $equipments = Equipment::with('category')->paginate(10);
        return view('admin.equipments.index', compact('equipments'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.equipments.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
        ]);
        
        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/equipments', $imageName);
            $data['image'] = $imageName;
        }
        
        Equipment::create($data);
        
        return redirect()->route('admin.equipments.index')
            ->with('success', 'Equipment created successfully.');
    }
    
    public function edit(Equipment $equipment)
    {
        $categories = Category::all();
        return view('admin.equipments.edit', compact('equipment', 'categories'));
    }
    
    public function update(Request $request, Equipment $equipment)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
        ]);
        
        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        if ($request->hasFile('image')) {
            // Delete old image
            if ($equipment->image) {
                Storage::delete('public/equipments/' . $equipment->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/equipments', $imageName);
            $data['image'] = $imageName;
        }
        
        $equipment->update($data);
        
        return redirect()->route('admin.equipments.index')
            ->with('success', 'Equipment updated successfully.');
    }
    
    public function destroy(Equipment $equipment)
    {
        // Delete image
        if ($equipment->image) {
            Storage::delete('public/equipments/' . $equipment->image);
        }
        
        $equipment->delete();
        
        return redirect()->route('admin.equipments.index')
            ->with('success', 'Equipment deleted successfully.');
    }
}