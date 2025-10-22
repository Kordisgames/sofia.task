<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'belmar_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country_code',
        'language',
        'password',
        'landing_url',
        'ip_address',
        'click_id',
        'quiz_answers',
        'custom1',
        'custom2',
        'custom3',
        'autologin_url',
        'status',
        'error_message',
    ];

    protected $casts = [
        'quiz_answers' => 'array',
    ];

    /**
     * Scope для фильтрации по статусу
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope для фильтрации по дате
     */
    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Получить полное имя
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
