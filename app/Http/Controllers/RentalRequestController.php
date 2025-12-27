<?php 

namespace App\Http\Controllers;

use App\Models\RentalRequest;
use App\Models\Property;
use Illuminate\Http\Request;

class RentalRequestController extends Controller
{
    public function create(Property $property)
    {
        if (auth()->user()->role !== 'tenant') {
            abort(403, 'فقط المستأجرون يمكنهم طلب التأجير');
        }
        if ($property->status !== 'متاح') {
            abort(403, 'هذا العقار غير متاح للتأجير حالياً');
        }

        return view('rental_requests.create', compact('property'));
    }

    public function store(Request $request, Property $property)
    {
        if (auth()->user()->role !== 'tenant') {
            abort(403, 'فقط المستأجرون يمكنهم طلب التأجير');
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);
        $rentalRequest = RentalRequest::create([
            'property_id' => $property->id,
            'tenant_id' => auth()->id(),
            'message' => $request->message,
            'status' => 'معلق'
        ]);
        $this->notifyAdmins($rentalRequest);

        return redirect()->route('dashboard')
            ->with('success', 'تم إرسال طلب التأجير بنجاح، سيتم مراجعته من قبل الإدارة');
    }
    public function index()
    {
        if (!in_array(auth()->user()->role, ['admin', 'trusted_admin'])) {
            abort(403, 'غير مصرح لك بعرض طلبات التأجير');
        }

        $rentalRequests = RentalRequest::with(['property', 'tenant'])
            ->where('status', 'معلق')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rental_requests.index', compact('rentalRequests'));
    }
    public function approve(RentalRequest $rentalRequest)
    {
        if (!auth()->user()->canManageAdmins()) {
            abort(403, 'ليس لديك صلاحية قبول طلبات التأجير');
        }

        $rentalRequest->update([
            'status' => 'موافق',
            'admin_id' => auth()->id(),
            'approved_at' => now()
        ]);
        return redirect()->route('contracts.create', [
            'property_id' => $rentalRequest->property_id,
            'user_id' => $rentalRequest->tenant_id
        ])->with('success', 'تم قبول الطلب، يمكنك الآن إنشاء العقد');
    }
    public function reject(RentalRequest $rentalRequest)
    {
        if (!auth()->user()->canManageAdmins()) {
            abort(403, 'ليس لديك صلاحية رفض طلبات التأجير');
        }

        $rentalRequest->update([
            'status' => 'مرفوض',
            'admin_id' => auth()->id()
        ]);

        return back()->with('success', 'تم رفض طلب التأجير');
    }

    private function notifyAdmins($rentalRequest)
    {
        $admins = \App\Models\AppUser::where('role', 'admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(
                'طلب تأجير جديد',
                "طلب تأجير جديد للعقار: {$rentalRequest->property->title}",
                'rental_request',
                ['rental_request_id' => $rentalRequest->id]
            );
        }
    }
}