@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex flex-row justify-content-between m-2">
                    <div><h4 class="p-2 card-title">User List</h4></div>
                </div>
                <table class="table table-bordered w-100" id="attendance-crud">
                    <thead>
                    <tr class="text-center">
                        <th>Name</th>
                        <th>User details</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{$user->name}}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('users.show',$user->id) }}">Show</a>
                            </td>
                        </tr>
                    @endforeach
@endsection
