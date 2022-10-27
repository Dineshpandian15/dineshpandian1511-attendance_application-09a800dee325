@extends('layouts.auth')
@section('content')
    <h1>Login</h1>
    <p class="text-medium-emphasis">Sign In to your account</p>
    <form class="md-float-material form-material" href="{{route('home')}}" method="POST">
        @csrf
        <div class="input-group mb-3"><span class="input-group-text">
                      <svg class="icon">
                        <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-user"></use>
                      </svg></span>
            <input class="form-control" type="text" name="email" placeholder="Username">
        </div>
        <div class="input-group mb-4"><span class="input-group-text">
                      <svg class="icon">
                        <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-lock-locked"></use>
                      </svg></span>
            <input class="form-control" type="password" name="password" placeholder="Password">
        </div>
        <div class="row">
            <div class="col-6">
                <button class="btn btn-primary px-4" type="submit">Login</button>
            </div>
            <div class="col-6 text-end">
                <button class="btn btn-link px-0" type="button">Forgot password?</button>
            </div>
        </div>
    </form>
@endsection
@section('register-content')
    <div>
        <h2>Sign up</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.</p>
        <button class="btn btn-lg btn-outline-light mt-3" type="button">Register Now!</button>
    </div>
@endsection
@section('scripts')
    <script src="{{asset('assets/vendors/@coreui/coreui/js/coreui.bundle.min.js')}}"></script>
    <script src="{{asset('assets/vendors/simplebar/js/simplebar.min.js')}}"></script>
@endsection
