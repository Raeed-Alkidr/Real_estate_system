<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'status',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime'
    ];

    const TYPE_SYSTEM = 'system';
    const TYPE_CONTRACT = 'contract';
    const TYPE_INVOICE = 'invoice';
    const TYPE_PAYMENT = 'payment';
    const TYPE_MAINTENANCE = 'maintenance';
    const TYPE_PROPERTY = 'property';
    const TYPE_USER = 'user';

    const STATUS_UNREAD = 'unread';
    const STATUS_READ = 'read';

    public function user()
    {
        return $this->belongsTo(AppUser::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('status', self::STATUS_UNREAD);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function markAsRead()
    {
        $this->update([
            'status' => self::STATUS_READ,
            'read_at' => now()
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'status' => self::STATUS_UNREAD,
            'read_at' => null
        ]);
    }

    public function isRead()
    {
        return $this->status === self::STATUS_READ;
    }

    public function isUnread()
    {
        return $this->status === self::STATUS_UNREAD;
    }

    public function getIconAttribute()
    {
        $icons = [
            self::TYPE_SYSTEM => 'fas fa-cog',
            self::TYPE_CONTRACT => 'fas fa-file-contract',
            self::TYPE_INVOICE => 'fas fa-file-invoice-dollar',
            self::TYPE_PAYMENT => 'fas fa-money-bill-wave',
            self::TYPE_MAINTENANCE => 'fas fa-tools',
            self::TYPE_PROPERTY => 'fas fa-home',
            self::TYPE_USER => 'fas fa-user'
        ];

        return $icons[$this->type] ?? 'fas fa-bell';
    }

    public function getColorAttribute()
    {
        $colors = [
            self::TYPE_SYSTEM => 'secondary',
            self::TYPE_CONTRACT => 'primary',
            self::TYPE_INVOICE => 'warning',
            self::TYPE_PAYMENT => 'success',
            self::TYPE_MAINTENANCE => 'info',
            self::TYPE_PROPERTY => 'dark',
            self::TYPE_USER => 'purple'
        ];

        return $colors[$this->type] ?? 'secondary';
    }
}