@extends('layouts.authregister')
@section('content')
    <form class="md-float-material form-material" href="{{route('register')}}" method="POST">
        @csrf
        <div class="input-group mb-3"><span class="input-group-text">
                    <svg class="icon">
                      <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-user"></use>

                    </svg></span>
            <input class="form-control" type="text" placeholder="Username" name="name">
            @error('name')
            <p>{{$message}}</p>
            @enderror
        </div>
        <div class="input-group mb-3"><span class="input-group-text">
                    <svg class="icon">
                      <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-envelope-open"></use>
                    </svg></span>
            <input class="form-control" type="text" placeholder="Email" name="email">
            @error('email')
            <p>{{$message}}</p>
            @enderror
        </div>
        <div class="input-group mb-3"><span class="input-group-text">
                    <svg class="icon">
                      <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-lock-locked"></use>
                    </svg></span>
            <input class="form-control" type="password" placeholder="Password" name="password">
            @error('password')
            <p>{{$message}}</p>
            @enderror
        </div>
        <div class="input-group mb-4"><span class="input-group-text">
                    <svg class="icon">
                      <use xlink:href="vendors/@coreui/icons/svg/free.svg#cil-lock-locked"></use>
                    </svg></span>
            <input class="form-control" type="password" placeholder="Repeat password" name="password_confirmation">
            @error('password_confirmation')
            <p>{{$message}}</p>
            @enderror
        </div>
        <button class="btn btn-block btn-success" type="submit">Create Account</button>
@endsection
@section('scripts')
            <script src="{{asset('vendors/@coreui/coreui/js/coreui.bundle.min.js')}}"></script>
            <script src="{{asset('vendors/simplebar/js/simplebar.min.js')}}"></script>
@endsection
