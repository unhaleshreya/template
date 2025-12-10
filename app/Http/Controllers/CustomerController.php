<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function store(Request $request)
{
    // dd($request->all());
    // Validate the request first
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:customers,email',
        'phone' => 'required|string|max:10',
        // Add other validations as needed
    ]);

    // Insert into customers table
    $customer = Customer::create([
        'admin_id' => Auth::id(), // if you want logged-in admin
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'currency' => $request->currency,
        'website' => $request->website,
        'notes' => $request->notes,
        'profile_photo' => $request->profile_photo,

        'billing_name' => $request->billing_name,
        'billing_address_line1' => $request->billing_address_line1,
        'billing_address_line2' => $request->billing_address_line2,
        'billing_country' => $request->billing_country,
        'billing_state' => $request->billing_state,
        'billing_city' => $request->billing_city,
        'billing_pincode' => $request->billing_pincode,

        'shipping_name' => $request->shipping_name,
        'shipping_address_line1' => $request->shipping_address_line1,
        'shipping_address_line2' => $request->shipping_address_line2,
        'shipping_country' => $request->shipping_country,
        'shipping_state' => $request->shipping_state,
        'shipping_city' => $request->shipping_city,
        'shipping_pincode' => $request->shipping_pincode,

        'bank_name' => $request->bank_name,
        'branch' => $request->branch,
        'account_holder_name' => $request->account_holder_name,
        'account_number' => $request->account_number,
        'ifsc' => $request->ifsc,
    ]);

    return redirect()->route('customers')->with('success', 'Customer added successfully!');

}
public function edit($id)
{
    $customer = Customer::findOrFail($id);
    return view('Customers.edit-customer', compact('customer'));
}
   
  public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:customers,email,' . $id,
            'phone'  => 'required|string|max:10',
        ]);

        $customer = Customer::findOrFail($id);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'currency' => $request->currency,
            'website' => $request->website,
            'notes' => $request->notes,
            'profile_photo' => $request->profile_photo,

            'billing_name' => $request->billing_name,
            'billing_address_line1' => $request->billing_address_line1,
            'billing_address_line2' => $request->billing_address_line2,
            'billing_country' => $request->billing_country,
            'billing_state' => $request->billing_state,
            'billing_city' => $request->billing_city,
            'billing_pincode' => $request->billing_pincode,

            'shipping_name' => $request->shipping_name,
            'shipping_address_line1' => $request->shipping_address_line1,
            'shipping_address_line2' => $request->shipping_address_line2,
            'shipping_country' => $request->shipping_country,
            'shipping_state' => $request->shipping_state,
            'shipping_city' => $request->shipping_city,
            'shipping_pincode' => $request->shipping_pincode,

            'bank_name' => $request->bank_name,
            'branch' => $request->branch,
            'account_holder_name' => $request->account_holder_name,
            'account_number' => $request->account_number,
            'ifsc' => $request->ifsc,
        ]);

        return redirect()->route('customers')->with('success', 'Customer updated successfully!');
    }
    public function destroy($id)
{
   $customer = Customer::findOrFail($id);
    $customer->delete();

    return redirect()->route('customers')->with('success', 'Customer deleted successfully.');
}

    
}
