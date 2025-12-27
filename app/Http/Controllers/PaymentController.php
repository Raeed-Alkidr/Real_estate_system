<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $payments = Payment::whereHas('invoice.contract.property', function($query) {
                $query->where('user_id', auth()->id());
            })->with('invoice.contract', 'user')->get();
        } 
        elseif (auth()->user()->role === 'tenant') {
            $payments = Payment::where('user_id', auth()->id())
                ->with('invoice.contract', 'user')->get();
        } 
        else {
            $payments = Payment::with('invoice.contract', 'user')->get();
        }
        
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تسجيل مدفوعات. المدفوعات تسجل تلقائياً عند السداد.');
        }
        
        $invoices = Invoice::where('status', 'غير_مدفوعة')->get();
        return view('payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك تسجيل مدفوعات. المدفوعات تسجل تلقائياً عند السداد.');
        }
        
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'payment_method' => 'required|in:بطاقة,تحويل بنكي',
            'transaction_id' => 'required|string'
        ]);

        $invoice = Invoice::find($request->invoice_id);
        Payment::create([
            'invoice_id' => $request->invoice_id,
            'user_id' => auth()->id(),
            'payment_time' => now(),    
            'payment_method' => $request->payment_method,
            'status' => 'ناجح',
            'amount' => $invoice->amount,
            'transaction_id' => $request->transaction_id
        ]);

        $invoice->update([
            'status' => 'مدفوعة',
            'payment_date' => now()
        ]);

        return redirect()->route('payments.index')->with('success', 'تم تسجيل الدفع بنجاح');
    }

    public function show(Payment $payment)
    {
        if (auth()->user()->role === 'owner') {
            if ($payment->invoice->contract->property->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا السجل');
            }
        }
        elseif (auth()->user()->role === 'tenant') {
            if ($payment->user_id !== auth()->id()) {
                abort(403, 'ليس لديك صلاحية لعرض هذا السجل');
            }
        }
        
        $payment->load('invoice.contract.property', 'user');
        return view('payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        if (auth()->user()->role === 'owner') {
            abort(403, 'لا يمكنك حذف سجلات الدفع');
        }
        
        if (auth()->user()->role === 'tenant') {
            abort(403, 'لا يمكنك حذف سجلات الدفع');
        }

        if (!in_array(auth()->user()->role, ['admin', 'trusted_admin', 'normal_admin'])) {
            abort(403, 'غير مصرح لك بهذا الإجراء');
        }
        
        $payment->delete();
        $payment->invoice->update(['status' => 'غير_مدفوعة']);
        return redirect()->route('payments.index')->with('success', 'تم حذف سجل الدفع بنجاح');
    }
}