<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Contract;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $invoices = Invoice::whereHas('contract.property', function($query) {
                $query->where('user_id', auth()->id());
            })->with('contract', 'user')->get();
        } 
        elseif (auth()->user()->role === 'tenant') {
            $invoices = Invoice::where('user_id', auth()->id())
                ->with('contract', 'user')->get();
        } 
        else {
            $invoices = Invoice::with('contract', 'user')->get();
        }
        
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'الفواتير تنشأ تلقائياً من العقود. لا يمكنك إنشاء فواتير يدوياً.');
        }
        
        $contracts = Contract::where('status', 'نشط')->get();
        return view('invoices.create', compact('contracts'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'الفواتير تنشأ تلقائياً من العقود. لا يمكنك إنشاء فواتير يدوياً.');
        }
        
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date'
        ]);

        $contract = Contract::find($request->contract_id);

        Invoice::create([
            'contract_id' => $request->contract_id,
            'user_id' => $contract->user_id,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'غير_مدفوعة',
            'invoice_number' => 'INV-' . date('Ymd') . '-' . rand(1000, 9999)
        ]);

        return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    public function show(Invoice $invoice)
    {

        if (auth()->user()->role === 'owner') {
            if ($invoice->contract->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذه الفاتورة');
            }
        }

        elseif (auth()->user()->role === 'tenant') {
            if ($invoice->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذه الفاتورة');
            }
        }
        
        $invoice->load('contract.property', 'user', 'payments');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تعديل الفواتير');
        }
        
        $contracts = Contract::where('status', 'نشط')->get();
        return view('invoices.edit', compact('invoice', 'contracts'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تعديل الفواتير');
        }
        
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:مدفوعة,غير_مدفوعة,ملغية' 
        ]);

        $invoice->update($request->all());

        return redirect()->route('invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح');
    }

    public function destroy(Invoice $invoice)
    {

        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك حذف الفواتير');
        }
        
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }
}