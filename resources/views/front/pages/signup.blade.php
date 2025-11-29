@extends('front.layouts.master') @section('content')
<section id="login-dashboard">
    <div class="container">
        <div class="row">
            
            <div class="col-xs-12 col-sm-12 col-md-10 col-lg-6 mt-2 mx-auto align-self-center">
                <div class="form-login new_signup_box " id="form-login">
                    <h2 class="mb-5 text-center">Create an Account</h2>
                    <form>
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                    <div class="position-relative relative-label">
                                        <label>Name</label>
                                        <input
                                            type="text"
                                            class="form-control input"
                                            placeholder="Name"
                                            name="name"
                                            id="name" autocomplete="off"
                                            value="{{old('name')}}"
                                        >
                                        <span id="names" style="color:red;"></span>
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                        <div class="position-relative relative-label">
                                            <label>Mobile Number</label>
                                            <input
                                                type="tel"
                                                class="form-control input"
                                                placeholder="Mobile Number"
                                                name="mobile_number" autocomplete="off"
                                                id="mobile_number"
                                                value="{{old('mobile_number')}}"
                                                maxlength="10"
                                            >
                                            <span id="mobile_numbers" style="color:red;"></span>
                                        </div>
                                    </div>
                                </div>
                         
                            <div class="mt-4">
                                <div class="position-relative relative-label">
                                    <label>Email</label>
                                    <input
                                        type="email"
                                        class="form-control input"
                                        name="email" autocomplete="off"
                                        placeholder="Email"
                                        id="email"
                                        value="{{old('email')}}"
                                    >
                                    <span id="emails" style="color:red;"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mt-4">
                                    <div class="position-relative relative-label">
                                        <label>Password</label>
                                        <input
                                            type="password" autocomplete="off"
                                            class="form-control input"
                                            placeholder="Password"
                                            id="password"
                                        >
                                        <span id="passwords" style="color:red;"></span>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mt-4">
                                    <div class="position-relative relative-label">
                                        <label>Confirm Password</label>
                                        <input
                                            type="password"
                                            class="form-control input" autocomplete="off"
                                            placeholder="Confirm Password"
                                            id="password_confirmation"
                                        >
                                        <span id="cpasswords" style="color:red;"></span>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="mt-4">
                                <div class="position-relative relative-label">
                                    <label>Refferal Code</label>
                                    <input
                                        type="tel"
                                        class="form-control input"
                                        placeholder="refferal_code" autocomplete="off"
                                        name="refferal_code"
                                        id="refferal_code"
                                        value="{{$code}}"
                                        maxlength="6"
                                    >
                                </div>
                            </div> -->
                            <div class="mt-4">
                                <input type="submit" value="CREATE ACCOUNT" id="registration">
                            </div>
                            <div class="mt-3">
                                <a href="{{route('customerLogin')}}" type="button" class="create-account">
                                    <span>Already have account?</span>
                                    Login Here
                                </a>
                            </div>
                        </div>
                    </form>
                    <div class="mt-3">
                        <p class="privacy-links">By clicking "Create account" you agree to our
                            <br>
                            <a href="#">Terms of Use</a> &amp;
                            <a href="{{route('privacy-policy')}}" target="_blank">Privacy Policy</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> @stop

@push('script')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
<script src="js/bootstrap.js" type="text/javascript"></script>
<script>
$(function(){
$("input").attr("autocomplete","off");
$("input").attr("autofocus","off");
})
</script>
@endpush

