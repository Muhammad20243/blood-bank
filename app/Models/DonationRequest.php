<?php

namespace App\Models;

use App\Models\Hospital;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DonationRequest extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'hospital_id',
        'gov_id',
        'blood_type_id',
        'quantity_needed',
        'description',
        'donation_date',
        'urgent',
        'latitude',
        'longitude',
    ];
  
    public function gov(): BelongsTo
    {
        return $this->belongsTo(Govs::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function bloodType(): BelongsTo
    {
        return $this->belongsTo(BloodType::class);
    }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'request_donors', 'request_id', 'donor_id')
            ->withPivot('status', 'donation_date')
            ->withTimestamps();
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donation_requests_id');
    }

}
