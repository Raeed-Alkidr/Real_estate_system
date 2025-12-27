<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AppUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'app_users';

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'phone', 
        'role',
        'is_trusted',
        'created_by_admin_id',
        'is_active'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'is_trusted' => 'boolean',
        'is_active' => 'boolean',
    ];
    public function profile()
    {
        return $this->hasOne(Profile::class, 'user_id');
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'user_id');
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'user_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'user_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(AppUser::class, 'created_by_admin_id');
    }
    
    public function createdUsers()
    {
        return $this->hasMany(AppUser::class, 'created_by_admin_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id')
                    ->orderBy('created_at', 'desc');
    }

    public function unreadNotifications()
    {
        return $this->notifications()->where('status', 'unread');
    }

    public function readNotifications()
    {
        return $this->notifications()->where('status', 'read');
    }

    public function unreadNotificationsCount()
    {
        return $this->unreadNotifications()->count();
    }

    public function notify($title, $message, $type = 'system', $data = [])
    {
        return $this->notifications()->create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'status' => 'unread'
        ]);
    }

    public function notifyUnusualLogin($ip, $device)
    {
        return $this->notify(
            'تسجيل دخول غير معتاد',
            "تم تسجيل دخول من جهاز جديد: {$device} من IP: {$ip}",
            'system',
            ['ip' => $ip, 'device' => $device, 'action' => 'unusual_login']
        );
    }

    public function isSuperAdmin()
    {
        return $this->id === 1;
    }
    
    public function canManageAdmins()
    {
        return $this->isSuperAdmin() || 
               ($this->role === 'admin' && $this->is_trusted);
    }
    
    public function canDeleteUser($targetUser)
    {
        if ($this->id === $targetUser->id) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }
        if ($this->canManageAdmins()) {
            return $targetUser->created_by_admin_id === $this->id;
        }
        return false;
    }
    
    public function canEditUser($targetUser)
    {
        if ($this->id === $targetUser->id) {
            return true;
        }
        if ($this->isSuperAdmin()) {
            return true;
        }
        if ($this->role === 'admin' && $this->is_trusted) {
            if ($targetUser->created_by_admin_id === $this->id) {
                return true;
            }
            
            if (in_array($targetUser->role, ['owner', 'tenant'])) {
                return true;
            }
        }
        return false;
    }
    
    public function canEditAdminRole($targetUser)
    {
        return $this->isSuperAdmin();
    }
    
    public function getRoleNameAttribute()
    {
        if ($this->role === 'admin') {
            return $this->is_trusted ? 'مدير موثوق' : 'مدير عادي';
        }
        
        return $this->role === 'owner' ? 'مالك' : 'مستأجر';
    }
    
    public function getStatusBadgeAttribute()
    {
        if (!$this->is_active) {
            return '<span class="badge bg-secondary">معطل</span>';
        }
        
        if ($this->role === 'admin') {
            $color = $this->is_trusted ? 'warning' : 'info';
            $text = $this->is_trusted ? 'مدير موثوق' : 'مدير عادي';
            return "<span class='badge bg-$color'>$text</span>";
        }
        
        $color = $this->role === 'owner' ? 'primary' : 'success';
        $text = $this->role === 'owner' ? 'مالك' : 'مستأجر';
        return "<span class='badge bg-$color'>$text</span>";
    }

    public function contact()
    {
        return $this->hasOne(Contact::class, 'user_id');
    }
                  
    public function getContactInfoAttribute()
    {
        return $this->contact ?? new Contact();
    }
}