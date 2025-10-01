<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'created_by',
        'start_time',
        'end_time',
        'status',
    ];
    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    // A meeting belongs to a user (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // A meeting has many agendas
    public function agendas()
    {
        return $this->hasMany(MeetingAgenda::class);
    }
    public function participants()
{
    return $this->hasMany(MeetingParticipant::class);
}

public function records()
{
    return $this->hasMany(MeetingRecord::class);
}


}
