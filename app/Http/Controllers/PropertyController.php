<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $properties = Property::where('user_id', auth()->id())
                ->with('user', 'images')->get();
        } else {
            $properties = Property::with('user', 'images')->get();
        }
        
        return view('properties.index', compact('properties'));
    }
    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:شقة,فيلا,مكتب',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $property = Property::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'type' => $request->type,
            'price' => $request->price,
            'location' => $request->location,
            'status' => 'متاح',
            'description' => $request->description
        ]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->route('properties.index')->with('success', 'تم إضافة العقار بنجاح');
    }

    public function show(Property $property)
    {
        if (auth()->user()->role === 'owner') {
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا العقار');
            }
        }
        
        $property->load('user', 'images', 'contracts', 'maintenanceRequests');
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        if (auth()->user()->role === 'owner') {
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتعديل هذا العقار');
            }
        }
        
        return view('properties.edit', compact('property'));
    }
    public function update(Request $request, Property $property)
    {
        if (auth()->user()->role === 'owner') {
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتعديل هذا العقار');
            }
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:شقة,فيلا,مكتب',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string',
            'status' => 'required|in:متاح,مؤجر,صيانة',
            'description' => 'nullable|string'
        ]);

        $property->update($request->all());

        return redirect()->route('properties.index')->with('success', 'تم تحديث العقار بنجاح');
    }
    public function destroy(Property $property)
    {
        if (auth()->user()->role === 'owner') {
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لحذف هذا العقار');
            }
        }
        if (auth()->user()->role === 'owner') {
            if ($property->contracts()->exists()) {
                abort(403, 'لا يمكن حذف عقار مرتبط بعقد نشط');
            }
        }
        
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'تم حذف العقار بنجاح');
    }

    public function addImage(Request $request, Property $property)
    {
        if (auth()->user()->role === 'owner') {
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لإضافة صور لهذا العقار');
            }
        }
        
        $request->validate([
            'image' => 'required|image'
        ]);

        $path = $request->file('image')->store('properties', 'public');
        
        PropertyImage::create([
            'property_id' => $property->id,
            'image_path' => $path
        ]);

        return back()->with('success', 'تم إضافة الصورة بنجاح');
    }
    public function deleteImage(PropertyImage $image)
    {
        if (auth()->user()->role === 'owner') {
            if ($image->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لحذف هذه الصورة');
            }
        }
        
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        
        return back()->with('success', 'تم حذف الصورة بنجاح');
    }
}