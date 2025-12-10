<?php $page = 'add-customer'; ?>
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
                            <h5>Add Customer</h5>
                        </div>
                    </div>
                    <!-- /Page Header -->
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group-item">
                                    <h5 class="form-title">Basic Details</h5>
                                    <div class="profile-picture">
                                        <div class="upload-profile">
                                            <div class="profile-img">
                                                <img id="blah" class="avatar"
                                                    src="{{ URL::asset('/assets/img/profiles/avatar-14.jpg') }}"
                                                    alt="profile-img">
                                            </div>
                                            <div class="add-profile">
                                                <h5>Upload a New Photo</h5>
                                                <span>Profile-pic.jpg</span>
                                            </div>
                                        </div>
                                        <div class="img-upload">
                                            <label class="btn btn-upload">
                                                Upload <input type="file">
                                            </label>
                                            <a class="btn btn-remove">Remove</a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="input-block mb-3">
                                                <label>Name <span class="text-danger">*</span></label>
                                                <input type="text" id="name" name="name" class="form-control"
                                                    placeholder="Enter Name">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="input-block mb-3">
                                                <label>Email <span class="text-danger">*</span></label>
                                                <input type="email" id="email" name="email" class="form-control"
                                                    placeholder="Enter Email Address">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="input-block mb-3">
                                                <label>Phone <span class="text-danger">*</span></label>
                                                <input type="text" id="mobile_code" class="form-control"
                                                    placeholder="Phone Number" name="phone">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="input-block mb-3">
                                                <label>Currency</label>
                                                <select class="select" name="currency" >
                                                    <option value="">Select Currency</option> <!-- empty value -->
                                                    <option value="INR">₹</option>
                                                    <option value="USD">$</option>
                                                    <option value="GBP">£</option>
                                                    <option value="EUR">€</option>
                                                </select>
                                            </div>

                                        </div>
                                    
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="input-block mb-3">
                                            <label>Website</label>
                                            <input type="text" class="form-control" id="website" name="website"
                                                placeholder="Enter Website Address">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="input-block mb-3">
                                            <label>Notes</label>
                                            <input type="text" id="notes" name="notes" class="form-control"
                                                placeholder="Enter Your Notes">
                                        </div>
                                    </div>
                                    </div>
                                </div>
                        </div>
                        <div class="form-group-item">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="billing-btn mb-2">
                                        <h5 class="form-title">Billing Address</h5>
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Name</label>
                                        <input type="text" class="form-control" id="billing_name" name="billing_name"
                                            placeholder="Enter Name">
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Address Line 1</label>
                                        <input type="text" class="form-control" id="billing_address_line1"
                                            name="billing_address_line1" placeholder="Enter Address 1">
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Address Line 2</label>
                                        <input type="text" class="form-control" id="billing_address_line2"
                                            name="billing_address_line2" placeholder="Enter Address 2">
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12">
                                            <div class="input-block mb-3">
                                                <label>Country</label>
                                                <input type="text" class="form-control" id="billing_country"
                                                    name="billing_country" placeholder="Enter Country">
                                            </div>
                                            <div class="input-block mb-3">
                                                <label>City</label>
                                                <input type="text" name="billing_city" id="billing_city"
                                                    class="form-control" placeholder="Enter City">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12">
                                            <div class="input-block mb-3">
                                                <label>State</label>
                                                <input type="text" class="form-control" id="billing_state"
                                                    name="billing_state" placeholder="Enter State">
                                            </div>
                                            <div class="input-block mb-3">
                                                <label>Pincode</label>
                                                <input type="text" class="form-control" id="billing_pincode"
                                                    name="billing_pincode" placeholder="Enter Pincode">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="billing-btn">
                                        <h5 class="form-title mb-0">Shipping Address</h5>
                                        <a href="#" class="btn btn-primary">Copy from Billing</a>
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Name</label>
                                        <input type="text" id="shipping_name" name="shipping_name"
                                            class="form-control" placeholder="Enter Name">
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Address Line 1</label>
                                        <input type="text" id="shipping_address_line1" name="shipping_address_line1"
                                            class="form-control" placeholder="Enter Address 1">
                                    </div>
                                    <div class="input-block mb-3">
                                        <label>Address Line 2</label>
                                        <input type="text" id="hipping_address_line2" name="hipping_address_line2"
                                            class="form-control" placeholder="Enter Address 2">
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12">
                                            <div class="input-block mb-3">
                                                <label>Country</label>
                                                <input type="text" class="form-control" id="shipping_country"
                                                    name="shipping_country" placeholder="Enter Country">
                                            </div>
                                            <div class="input-block mb-3">
                                                <label>City</label>
                                                <input type="text" class="form-control" id="shipping_city"
                                                    name="shipping_city" placeholder="Enter City">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12">
                                            <div class="input-block mb-3">
                                                <label>State</label>
                                                <input type="text" class="form-control" id="shipping_state"
                                                    name="shipping_state" placeholder="Enter State">
                                            </div>
                                            <div class="input-block mb-3">
                                                <label>Pincode</label>
                                                <input type="text" class="form-control" id="shipping_pincode"
                                                    name="shipping_pincode" placeholder="Enter Pincode">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group-customer customer-additional-form">
                            <div class="row">
                                <h5 class="form-title">Bank Details</h5>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="input-block mb-3">
                                        <label>Bank Name</label>
                                        <input type="text" id="bank_name" name="bank_name" class="form-control"
                                            placeholder="Enter Bank Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <div class="input-block mb-3">
                                        <label>Branch</label>
                                        <input type="text" class="form-control" id="branch" name="branch"
                                            placeholder="Enter Branch Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12">
                                    <div class="input-block mb-3">
                                        <label>Account Holder Name</label>
                                        <input type="text" class="form-control" id="account_holder_name"
                                            name="account_holder_name" placeholder="Enter Account Holder Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12">
                                    <div class="input-block mb-3">
                                        <label>Account Number</label>
                                        <input type="text" class="form-control" id="account_number"
                                            name="account_number" placeholder="Enter Account Number">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12">
                                    <div class="input-block mb-3">
                                        <label>IFSC</label>
                                        <input type="text" id="ifsc" name="ifsc" class="form-control"
                                            placeholder="Enter IFSC Code">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="add-customer-btns text-end">
                            <a href="{{ url('customers') }}" class="btn customer-btn-cancel">Cancel</a>
                            <button type="submit" id="addBannerbtn" class="btn customer-btn-save">Save Changes</button>
                            {{-- <a href="" class="btn customer-btn-save">Save Changes</a> --}}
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
