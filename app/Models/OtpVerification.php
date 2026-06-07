<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    public $timestamps = false;

    protected $fillable = ['email', 'otp', 'form_data', 'expires_at', 'attempts'];

    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'attempts' => 'integer',
    ];

    /**
     * Check if the OTP has expired.
     */
    public function isExpired(): bool
    {
        return now()->greaterThan($this->expires_at);
    }

    /**
     * Get the decoded form data.
     */
    public function getFormData(): array
    {
        return json_decode($this->form_data, true) ?? [];
    }
}
