<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use App\Models\AppUser;
use App\Models\Invoice;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $contracts = Contract::whereHas('property', function($query) {
                $query->where('user_id', auth()->id());
            })->with('property', 'user')->get();
        } else {
            $contracts = Contract::with('property', 'user')->get();
        }
        
        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'ليس لديك صلاحية إنشاء عقود');
        }
        
        $properties = Property::where('status', 'متاح')->get();
        $tenants = AppUser::where('role', 'tenant')->get();
        return view('contracts.create', compact('properties', 'tenants'));
    }

    public function store(Request $request)
    {

        if (auth()->user()->role === 'owner') {
            abort(403, 'ليس لديك صلاحية إنشاء عقود');
        }
        
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'user_id' => 'required|exists:app_users,id',
            'rental_details' => 'required|string',
            'financial_terms' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0'
        ]);


        $contract = Contract::create([
            'property_id' => $request->property_id,
            'user_id' => $request->user_id,
            'rental_details' => $request->rental_details,
            'financial_terms' => $request->financial_terms,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'security_deposit' => $request->security_deposit ?? 0,
            'status' => 'نشط'
        ]);

        try {
            $invoice = new Invoice();
            $invoice->contract_id = $contract->id;
            $invoice->user_id = $contract->user_id;
            $invoice->invoice_number = 'INV-' . date('Ymd') . '-' . $contract->id;
            $invoice->amount = $contract->monthly_rent;
            $invoice->due_date = $contract->start_date;
            $invoice->status = 'غير_مدفوعة';
            $invoice->description = 'فاتورة إيجار أولى - عقد #' . $contract->id;
            $invoice->save();
            
            $successMessage = 'تم إنشاء العقد والفاتورة الأولى بنجاح';
            
        } catch (\Exception $e) {
            \Log::error('خطأ في إنشاء فاتورة للعقد الجديد: ' . $e->getMessage());
            $successMessage = 'تم إنشاء العقد بنجاح';
        }

        Property::where('id', $request->property_id)->update(['status' => 'مؤجر']);

        return redirect()->route('contracts.index')->with('success', $successMessage ?? 'تم إنشاء العقد بنجاح');
    }

    public function show(Contract $contract)
    {
        if (auth()->user()->role === 'owner') {
            if ($contract->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا العقد');
            }
        }
        
        $contract->load('property', 'user', 'invoices');
        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'ليس لديك صلاحية تعديل العقود');
        }
        
        $properties = Property::all();
        $tenants = AppUser::where('role', 'tenant')->get();
        return view('contracts.edit', compact('contract', 'properties', 'tenants'));
    }

    public function update(Request $request, Contract $contract)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'ليس لديك صلاحية تعديل العقود');
        }
        
        $request->validate([
            'rental_details' => 'required|string',
            'financial_terms' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0',
            'status' => 'required|in:نشط,منتهي,ملغي'
        ]);

        $contract->update($request->all());

        return redirect()->route('contracts.index')->with('success', 'تم تحديث العقد بنجاح');
    }

    public function destroy(Contract $contract)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'ليس لديك صلاحية حذف العقود');
        }

        Property::where('id', $contract->property_id)->update(['status' => 'متاح']);
        
        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'تم حذف العقد بنجاح');
    }
}