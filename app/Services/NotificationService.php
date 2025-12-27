<?php


namespace App\Services;

use App\Models\AppUser;
use App\Models\Notification;
use App\Models\RentalRequest;

class NotificationService
{

    public static function sendToUser($userId, $title, $message, $type = 'system', $data = [])
    {
        $user = AppUser::find($userId);
        
        if ($user) {
            return $user->notify($title, $message, $type, $data);
        }
        
        return null;
    }

 
    public static function sendToUsers($userIds, $title, $message, $type = 'system', $data = [])
    {
        $notifications = [];
        
        foreach ($userIds as $userId) {
            $notification = self::sendToUser($userId, $title, $message, $type, $data);
            if ($notification) {
                $notifications[] = $notification;
            }
        }
        
        return $notifications;
    }

    public static function sendToAdmins($title, $message, $type = 'system', $data = [])
    {
        $admins = AppUser::where('role', 'admin')->get();
        
        $notifications = [];
        foreach ($admins as $admin) {
            $notification = $admin->notify($title, $message, $type, $data);
            if ($notification) {
                $notifications[] = $notification;
            }
        }
        
        return $notifications;
    }


    public static function sendToOwners($title, $message, $type = 'system', $data = [])
    {
        $owners = AppUser::where('role', 'owner')->get();
        
        $notifications = [];
        foreach ($owners as $owner) {
            $notification = $owner->notify($title, $message, $type, $data);
            if ($notification) {
                $notifications[] = $notification;
            }
        }
        
        return $notifications;
    }

    const TYPE_RENTAL_REQUEST = 'rental_request';
    const TYPE_CONTRACT = 'contract';
    const TYPE_INVOICE = 'invoice';
    const TYPE_PAYMENT = 'payment';
    const TYPE_MAINTENANCE = 'maintenance';
    const TYPE_PROPERTY = 'property';
    const TYPE_USER = 'user';


    
    public static function newContract($contract)
    {
        self::sendToUser($contract->user_id,
            'عقد إيجار جديد',
            "تم تأجير عقار '{$contract->property->title}' لك",
            self::TYPE_CONTRACT,
            ['contract_id' => $contract->id, 'property_id' => $contract->property_id]
        );

        self::sendToUser($contract->property->user_id,
            'عقد جديد لعقارك',
            "تم تأجير عقارك '{$contract->property->title}'",
            self::TYPE_CONTRACT,
            ['contract_id' => $contract->id, 'property_id' => $contract->property_id]
        );

        self::sendToAdmins(
            'عقد جديد مكتمل',
            "تم إنشاء عقد جديد #{$contract->id}",
            self::TYPE_CONTRACT,
            ['contract_id' => $contract->id]
        );
    }

    
    public static function newInvoice($invoice)
    {
        self::sendToUser($invoice->user_id,
            'فاتورة جديدة',
            "فاتورة جديدة #{$invoice->invoice_number} بقيمة {$invoice->amount} $",
            self::TYPE_INVOICE,
            ['invoice_id' => $invoice->id, 'amount' => $invoice->amount]
        );
    }

    public static function invoicePaid($invoice)
    {
        $ownerId = $invoice->contract->property->user_id;
        self::sendToUser($ownerId,
            'فاتورة مسددة',
            "تم تسديد فاتورة #{$invoice->invoice_number} لعقارك",
            self::TYPE_INVOICE,
            ['invoice_id' => $invoice->id]
        );
    }

    
    public static function newPayment($payment)
    {
        self::sendToUser($payment->user_id,
            'دفعة مسجلة',
            "تم تسجيل دفعة #{$payment->id} بمبلغ {$payment->amount} $",
            self::TYPE_PAYMENT,
            ['payment_id' => $payment->id, 'amount' => $payment->amount]
        );

        $ownerId = $payment->invoice->contract->property->user_id;
        self::sendToUser($ownerId,
            'دفعة مستلمة',
            "تم استلام دفعة #{$payment->id} بمبلغ {$payment->amount} $",
            self::TYPE_PAYMENT,
            ['payment_id' => $payment->id, 'amount' => $payment->amount]
        );
    }


    
    public static function newMaintenance($maintenance)
    {
        self::sendToUser($maintenance->property->user_id,
            'طلب صيانة جديد',
            "طلب صيانة #{$maintenance->id} للعقار '{$maintenance->property->title}'",
            self::TYPE_MAINTENANCE,
            ['maintenance_id' => $maintenance->id, 'problem' => $maintenance->problem]
        );
        self::sendToUser($maintenance->user_id,
            'طلب صيانة مسجل',
            "تم تسجيل طلب الصيانة #{$maintenance->id}",
            self::TYPE_MAINTENANCE,
            ['maintenance_id' => $maintenance->id]
        );
    }

    public static function maintenanceUpdated($maintenance)
    {
        self::sendToUser($maintenance->user_id,
            'تحديث حالة الصيانة',
            "تم تحديث حالة طلب الصيانة #{$maintenance->id} إلى '{$maintenance->status}'",
            self::TYPE_MAINTENANCE,
            ['maintenance_id' => $maintenance->id, 'status' => $maintenance->status]
        );

        self::sendToUser($maintenance->property->user_id,
            'تحديث حالة الصيانة',
            "تم تحديث حالة طلب الصيانة #{$maintenance->id} إلى '{$maintenance->status}'",
            self::TYPE_MAINTENANCE,
            ['maintenance_id' => $maintenance->id, 'status' => $maintenance->status]
        );
    }


    
    public static function newProperty($property)
    {

        self::sendToUser($property->user_id,
            'عقار جديد مضاف',
            "تم إضافة عقار جديد '{$property->title}'",
            self::TYPE_PROPERTY,
            ['property_id' => $property->id]
        );


        self::sendToAdmins(
            'عقار جديد مضاف للنظام',
            "عقار جديد '{$property->title}' مضاف بواسطة {$property->user->name}",
            self::TYPE_PROPERTY,
            ['property_id' => $property->id]
        );
    }


    
    public static function newUser($user)
    {
        self::sendToAdmins(
            'مستخدم جديد مسجل',
            "مستخدم جديد مسجل: {$user->name} ({$user->email})",
            self::TYPE_USER,
            ['user_id' => $user->id, 'role' => $user->role]
        );
    }


    
    public static function newRentalRequest($rentalRequest)
    {
        $admins = AppUser::where('role', 'admin')
            ->where('is_active', true)
            ->get();

        foreach ($admins as $admin) {
            self::sendToUser(
                $admin->id,
                'طلب تأجير جديد',
                "طلب تأجير جديد للعقار: {$rentalRequest->property->title}",
                self::TYPE_RENTAL_REQUEST,
                [
                    'rental_request_id' => $rentalRequest->id,
                    'property_id' => $rentalRequest->property_id,
                    'tenant_name' => $rentalRequest->tenant->name
                ]
            );
        }

        self::sendToUser(
            $rentalRequest->property->user_id,
            'طلب تأجير لعقارك',
            "طلب تأجير جديد للعقار: {$rentalRequest->property->title}",
            self::TYPE_RENTAL_REQUEST,
            [
                'rental_request_id' => $rentalRequest->id,
                'property_id' => $rentalRequest->property_id,
                'tenant_name' => $rentalRequest->tenant->name
            ]
        );
    }

    public static function rentalRequestUpdated($rentalRequest)
    {
        self::sendToUser(
            $rentalRequest->tenant_id,
            'تحديث حالة طلب التأجير',
            "تم تحديث حالة طلب التأجير #{$rentalRequest->id} إلى '{$rentalRequest->status}'",
            self::TYPE_RENTAL_REQUEST,
            [
                'rental_request_id' => $rentalRequest->id,
                'status' => $rentalRequest->status,
                'property_id' => $rentalRequest->property_id
            ]
        );

        self::sendToUser(
            $rentalRequest->property->user_id,
            'تحديث حالة طلب التأجير',
            "تم تحديث حالة طلب التأجير #{$rentalRequest->id} للعقار '{$rentalRequest->property->title}' إلى '{$rentalRequest->status}'",
            self::TYPE_RENTAL_REQUEST,
            [
                'rental_request_id' => $rentalRequest->id,
                'status' => $rentalRequest->status,
                'property_id' => $rentalRequest->property_id
            ]
        );
    }


    public static function checkScheduledNotifications()
    {
        $invoices = \App\Models\Invoice::where('status', 'غير_مدفوعة')
            ->whereDate('due_date', '<', now())
            ->get();

        foreach ($invoices as $invoice) {
            $daysLate = now()->diffInDays($invoice->due_date);
            
            self::sendToUser($invoice->user_id,
                'فاتورة متأخرة',
                "فاتورة #{$invoice->invoice_number} متأخرة {$daysLate} يوم",
                self::TYPE_INVOICE,
                ['invoice_id' => $invoice->id, 'days_late' => $daysLate]
            );
        }

        $contracts = \App\Models\Contract::where('status', 'نشط')
            ->whereDate('end_date', '<=', now()->addDays(7))
            ->whereDate('end_date', '>', now())
            ->get();

        foreach ($contracts as $contract) {
            $daysLeft = now()->diffInDays($contract->end_date);

            self::sendToUser($contract->user_id,
                'عقد قريب من الانتهاء',
                "عقدك #{$contract->id} ينتهي خلال {$daysLeft} يوم",
                self::TYPE_CONTRACT,
                ['contract_id' => $contract->id, 'days_left' => $daysLeft]
            );

            self::sendToUser($contract->property->user_id,
                'عقد قريب من الانتهاء',
                "عقد #{$contract->id} لعقارك ينتهي خلال {$daysLeft} يوم",
                self::TYPE_CONTRACT,
                ['contract_id' => $contract->id, 'days_left' => $daysLeft]
            );
        }
    }
}