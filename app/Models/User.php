<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    use Notifiable;

    protected $fillable = [
        'name',
        'church_name',
        'location',
        'username',
        'email',
        'phone',
        'password',
        'role',
        'profile',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
{
    return $this->role === 'admin';
}


// User can create many meetings
public function meetings()
{
    return $this->hasMany(Meeting::class, 'created_by');
}
public function meetingParticipations()
{
    return $this->hasMany(MeetingParticipant::class);
}
public function meetingRecords()
{
    return $this->hasMany(MeetingRecord::class);
}



}
