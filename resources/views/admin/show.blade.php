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
                        <th>Id</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Project</th>
                        <th>Task</th>
                        <th>Choose Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($user->attendances as $value)
                        <tr>
                            <td>{{$value->id}}</td>
                            <td>{{$value->date}}</td>
                            <td>{{$value->description}}</td>
                            <td>{{$value->project}}</td>
                            <td>{{$value->task}}</td>
                            <td>{{$value->choose_time}}</td>
                            <td>@if($value->status==0)
                                    <span class=" p-2 m-1 badge bg-warning text-white">Pending</span>
                                @elseif($value->status==1)
                                    <span class=" p-2 m-1 badge bg-success text-white">Approved</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('approve',$value->id) }}">Approve</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
