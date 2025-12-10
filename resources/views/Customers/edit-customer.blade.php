<?php $page = 'edit-customer'; ?>
@extends('layout.mainlayout')
@section('content')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="card mb-0">
                <div class="card-body">
                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="content-page-header">
                            <h5>Edit Customer</h5>
                        </div>
                    </div>
                    <!-- /Page Header -->
                    <div class="row">
                        <div class="col-md-12">
                           <form action="{{ route('customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group-item">
        <h5 class="form-title">Basic Details</h5>

        <div class="profile-picture">
            <div class="upload-profile">
                <div class="profile-img">
                    <img id="blah" class="avatar"
                        src="{{ $customer->profile_photo ? asset('storage/'.$customer->profile_photo) : URL::asset('/assets/img/profiles/avatar-14.jpg') }}"
                        alt="profile-img">
                </div>
                <div class="add-profile">
                    <h5>Upload a New Photo</h5>
                    <span>{{ $customer->profile_photo }}</span>
                </div>
            </div>
            <div class="img-upload">
                <label class="btn btn-upload">
                    Upload <input type="file" name="profile_photo">
                </label>
                <a class="btn btn-remove">Remove</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ $customer->email }}" required>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}" required>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Currency</label>
                    <select class="select" name="currency">
                        <option value="">Select Currency</option>
                        <option value="INR" {{ $customer->currency == 'INR' ? 'selected' : '' }}>₹</option>
                        <option value="USD" {{ $customer->currency == 'USD' ? 'selected' : '' }}>$</option>
                        <option value="GBP" {{ $customer->currency == 'GBP' ? 'selected' : '' }}>£</option>
                        <option value="EUR" {{ $customer->currency == 'EUR' ? 'selected' : '' }}>€</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Website</label>
                    <input type="text" name="website" class="form-control" value="{{ $customer->website }}">
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="input-block mb-3">
                    <label>Notes</label>
                    <input type="text" name="notes" class="form-control" value="{{ $customer->notes }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Billing & Shipping Address --}}
    <div class="form-group-item">
        <div class="row">
            <div class="col-md-6">
                <h5 class="form-title">Billing Address</h5>
                <div class="input-block mb-3">
                    <label>Name</label>
                    <input type="text" name="billing_name" class="form-control" value="{{ $customer->billing_name }}">
                </div>
                <div class="input-block mb-3">
                    <label>Address Line 1</label>
                    <input type="text" name="billing_address_line1" class="form-control" value="{{ $customer->billing_address_line1 }}">
                </div>
                <div class="input-block mb-3">
                    <label>Address Line 2</label>
                    <input type="text" name="billing_address_line2" class="form-control" value="{{ $customer->billing_address_line2 }}">
                </div>
                <div class="input-block mb-3">
                    <label>Country</label>
                    <input type="text" name="billing_country" class="form-control" value="{{ $customer->billing_country }}">
                </div>
                <div class="input-block mb-3">
                    <label>State</label>
                    <input type="text" name="billing_state" class="form-control" value="{{ $customer->billing_state }}">
                </div>
                <div class="input-block mb-3">
                    <label>City</label>
                    <input type="text" name="billing_city" class="form-control" value="{{ $customer->billing_city }}">
                </div>
                <div class="input-block mb-3">
                    <label>Pincode</label>
                    <input type="text" name="billing_pincode" class="form-control" value="{{ $customer->billing_pincode }}">
                </div>
            </div>

            <div class="col-md-6">
                <h5 class="form-title">Shipping Address</h5>
                <div class="input-block mb-3">
                    <label>Name</label>
                    <input type="text" name="shipping_name" class="form-control" value="{{ $customer->shipping_name }}">
                </div>
                <div class="input-block mb-3">
                    <label>Address Line 1</label>
                    <input type="text" name="shipping_address_line1" class="form-control" value="{{ $customer->shipping_address_line1 }}">
                </div>
                <div class="input-block mb-3">
                    <label>Address Line 2</label>
                    <input type="text" name="shipping_address_line2" class="form-control" value="{{ $customer->shipping_address_line2 }}">
                </div>
                <div class="input-block mb-3">
                    <label>Country</label>
                    <input type="text" name="shipping_country" class="form-control" value="{{ $customer->shipping_country }}">
                </div>
                <div class="input-block mb-3">
                    <label>State</label>
                    <input type="text" name="shipping_state" class="form-control" value="{{ $customer->shipping_state }}">
                </div>
                <div class="input-block mb-3">
                    <label>City</label>
                    <input type="text" name="shipping_city" class="form-control" value="{{ $customer->shipping_city }}">
                </div>
                <div class="input-block mb-3">
                    <label>Pincode</label>
                    <input type="text" name="shipping_pincode" class="form-control" value="{{ $customer->shipping_pincode }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Bank Details --}}
    <div class="form-group-customer customer-additional-form">
        <h5 class="form-title">Bank Details</h5>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <label>Bank Name</label>
                <input type="text" name="bank_name" class="form-control" value="{{ $customer->bank_name }}">
            </div>
            <div class="col-lg-4 col-md-6">
                <label>Branch</label>
                <input type="text" name="branch" class="form-control" value="{{ $customer->branch }}">
            </div>
            <div class="col-lg-4 col-md-6">
                <label>Account Holder Name</label>
                <input type="text" name="account_holder_name" class="form-control" value="{{ $customer->account_holder_name }}">
            </div>
            <div class="col-lg-4 col-md-6">
                <label>Account Number</label>
                <input type="text" name="account_number" class="form-control" value="{{ $customer->account_number }}">
            </div>
            <div class="col-lg-4 col-md-6">
                <label>IFSC</label>
                <input type="text" name="ifsc" class="form-control" value="{{ $customer->ifsc }}">
            </div>
        </div>
    </div>

    <div class="add-customer-btns text-end mt-3">
        <a href="" class="btn customer-btn-cancel">Cancel</a>
        <button type="submit" class="btn customer-btn-save">Save Changes</button>
    </div>
</form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
