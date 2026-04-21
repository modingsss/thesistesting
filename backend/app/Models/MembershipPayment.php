<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_application_id',
        'amount',
        'proof_path',
        'member_proof_path',
        'channel',
        'paymongo_checkout_id',
        'paymongo_payment_reference',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'payment_date',
        'receipt_number',
        'frontdesk_received_by',
        'frontdesk_received_at',
        'frontdesk_remitted_by',
        'frontdesk_remitted_at',
        'remittance_reference',
        'remittance_notes',
        'finance_received_by',
        'finance_received_at',
        'finance_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
        'payment_date' => 'date',
        'frontdesk_received_at' => 'datetime',
        'frontdesk_remitted_at' => 'datetime',
        'finance_received_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
