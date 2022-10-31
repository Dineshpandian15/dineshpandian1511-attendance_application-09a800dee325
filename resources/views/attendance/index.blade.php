@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex flex-row justify-content-between m-2">
                    <div><h4 class="p-2 card-title">Attendance</h4></div>
                    @role('user')
                    <div><a class="btn btn-info btn-sm" href="{{route('attendance.create')}}">Create Entry</a></div>
                    @endrole
                    @role('admin')
                    <div><a class="btn btn-info btn-sm" href="{{route('approve-all')}}">Approve all</a></div>
                    @endrole
                </div>
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <table class="table table-bordered w-100 attendance-crud">
                    <thead>
                    <tr class="text-center">
                        <th>Id</th>
                        <th>Username</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Project</th>
                        <th>Task</th>
                        <th>Choose Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </main>
@endsection

