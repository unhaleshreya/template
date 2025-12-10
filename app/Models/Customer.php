<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Table name (optional if following Laravel convention)
    protected $table = 'customers';

    // Mass assignable fields
    protected $fillable = [
        'admin_id',
        'name',
        'email',
        'phone',
        'currency',
        'website',
        'notes',
        'profile_photo',

        // Billing Address
        'billing_name',
        'billing_address_line1',
        'billing_address_line2',
        'billing_country',
        'billing_state',
        'billing_city',
        'billing_pincode',

        // Shipping Address
        'shipping_name',
        'shipping_address_line1',
        'shipping_address_line2',
        'shipping_country',
        'shipping_state',
        'shipping_city',
        'shipping_pincode',

        // Bank Details
        'bank_name',
        'branch',
        'account_holder_name',
        'account_number',
        'ifsc',
    ];

    /**
     * Relationship with Admin (User model)
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
