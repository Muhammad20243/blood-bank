<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\BloodType;
use App\Models\DonationRequest;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'roles_name' => 'array',

    ];

    protected $fillable = [
        'name',
        'gender',
        'email',
        'password',
        'phone',
        'user_type',
        'blood_type_id',
        'gov_id',
        'last_donation_date',
        'roles_name',
        'Status',
        'hospital_id', // ✅ تأكد من وجود هذا السطر
        'health_status',
        'role_as'
    ];
    public function bloodType(): BelongsTo
    {
        return $this->belongsTo(BloodType::class);
    }
    public function gov(): BelongsTo
    {
        return $this->belongsTo(Govs::class);
    }
    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
    public function donationRequests(): BelongsToMany
    {
        return $this->belongsToMany(DonationRequest::class, 'request_donors', 'donor_id', 'request_id')
            ->withPivot('status', 'donation_date')
            ->withTimestamps();
    }
    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class)->withTimestamps();
    }
    public function donations()
    {
        return $this->hasMany(\App\Models\Donation::class, 'donor_id');
    }
}
