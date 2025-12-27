<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Property;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $maintenanceRequests = MaintenanceRequest::whereHas('property', function($query) {
                $query->where('user_id', auth()->id());
            })->with('property', 'user')->get();
        } 
        elseif (auth()->user()->role === 'tenant') {
            $maintenanceRequests = MaintenanceRequest::where('user_id', auth()->id())
                ->with('property', 'user')->get();
        } 
        else {
            $maintenanceRequests = MaintenanceRequest::with('property', 'user')->get();
        }
        
        return view('maintenance.index', compact('maintenanceRequests'));
    }

    public function create()
    {
        if (auth()->user()->role === 'owner') {
            $properties = Property::where('user_id', auth()->id())->get();
        } 
        elseif (auth()->user()->role === 'tenant') {
            $properties = Property::whereHas('contracts', function($query) {
                $query->where('user_id', auth()->id())
                      ->where('status', 'نشط');
            })->get();
        } 
        else {
            $properties = Property::all();
        }
        if ($properties->isEmpty()) {
            return redirect()->route('maintenance.index')
                ->with('error', 'ليس لديك عقارات يمكنك تقديم طلبات صيانة لها.');
        }
        
        return view('maintenance.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'problem' => 'required|string|max:255',
            'maintenance_location' => 'required|string',
            'priority' => 'required|in:عاجل,عادي',
            'description' => 'required|string'
        ]);
        if (auth()->user()->role === 'owner') {
            $property = Property::find($request->property_id);
            if ($property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتقديم طلب صيانة لهذا العقار');
            }
        } elseif (auth()->user()->role === 'tenant') {
            $hasContract = \App\Models\Contract::where('property_id', $request->property_id)
                ->where('user_id', auth()->id())
                ->where('status', 'نشط')
                ->exists();
            
            if (!$hasContract) {
                abort(403, 'ليس لديك عقد نشط لهذا العقار');
            }
        }

        MaintenanceRequest::create([
            'property_id' => $request->property_id,
            'user_id' => auth()->id(),
            'problem' => $request->problem,
            'maintenance_location' => $request->maintenance_location,
            'priority' => $request->priority,
            'description' => $request->description,
            'status' => 'معلق'
        ]);

        return redirect()->route('maintenance.index')->with('success', 'تم تقديم طلب الصيانة بنجاح');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            if ($maintenanceRequest->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا الطلب');
            }
        }
        elseif (auth()->user()->role === 'tenant') {
            if ($maintenanceRequest->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا الطلب');
            }
        }
        
        $maintenanceRequest->load('property', 'user');
        return view('maintenance.show', compact('maintenanceRequest'));
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تعديل طلبات الصيانة');
        }
        if (auth()->user()->role === 'tenant') {
            if ($maintenanceRequest->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتعديل هذا الطلب');
            }
            if ($maintenanceRequest->status !== 'معلق') {
                abort(403, 'لا يمكن تعديل الطلب بعد بدء المعالجة');
            }
        }
        
        $properties = Property::all();
        return view('maintenance.edit', compact('maintenanceRequest', 'properties'));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تعديل طلبات الصيانة');
        }
        if (auth()->user()->role === 'tenant') {
            if ($maintenanceRequest->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتعديل هذا الطلب');
            }
            if ($maintenanceRequest->status !== 'معلق') {
                abort(403, 'لا يمكن تعديل الطلب بعد بدء المعالجة');
            }
        }
        
        $request->validate([
            'problem' => 'required|string|max:255',
            'maintenance_location' => 'required|string',
            'priority' => 'required|in:عاجل,عادي',
            'status' => 'required|in:معلق,قيد المعالجة,مكتمل',
            'description' => 'required|string'
        ]);

        $maintenanceRequest->update($request->all());

        return redirect()->route('maintenance.index')->with('success', 'تم تحديث طلب الصيانة بنجاح');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك حذف طلبات الصيانة');
        }
        if (in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin'])) {
            $maintenanceRequest->delete();
            return redirect()->route('maintenance.index')->with('success', 'تم حذف طلب الصيانة بنجاح');
        }
        if (auth()->user()->role === 'tenant' && $maintenanceRequest->user_id === auth()->id()) {
            if ($maintenanceRequest->status === 'معلق') {
                $maintenanceRequest->delete();
                return redirect()->route('maintenance.index')->with('success', 'تم حذف طلب الصيانة بنجاح');
            } else {
                abort(403, 'لا يمكن حذف الطلب بعد بدء المعالجة');
            }
        }
        
        abort(403, 'غير مصرح لك بهذا الإجراء');
    }

    public function markAsCompleted(MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            if ($maintenanceRequest->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتحديث حالة هذا الطلب');
            }
        }
        elseif (!in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin'])) {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }

        $maintenanceRequest->update(['status' => 'مكتمل']);
        return back()->with('success', 'تم تحديث حالة الطلب إلى مكتمل');
    }

    public function updateStatus(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        if (auth()->user()->role === 'owner') {
            if ($maintenanceRequest->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لتحديث حالة هذا الطلب');
            }
            
            $request->validate([
                'status' => 'required|in:قيد المعالجة,مكتمل'
            ]);
            
            $maintenanceRequest->update(['status' => $request->status]);
            
            return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
        }
        
        abort(403, 'غير مصرح لك بهذا الإجراء');
    }
}