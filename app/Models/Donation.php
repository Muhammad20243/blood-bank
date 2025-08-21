<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;
    protected $fillable = [
        'donor_id',
        'hospital_id',
        'donation_requests_id',
        'date'
    ];

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
    public function donationRequest()
    {
        return $this->belongsTo(DonationRequest::class, 'donation_requests_id');
    }
}
