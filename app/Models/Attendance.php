<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['user_id', 'method', 'device_id', 'date', 'clock_in', 'clock_out', 'clock_in_location', 'clock_out_location', 'wifi_ip', 'is_late', 'is_half_day', 'overtime_mins', 'status', 'remarks', 'is_locked'];
    protected $casts = ['date' => 'date', 'is_late' => 'boolean', 'is_half_day' => 'boolean', 'is_locked' => 'boolean'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
