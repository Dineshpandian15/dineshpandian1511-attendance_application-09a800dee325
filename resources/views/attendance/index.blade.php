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
                <table class="table table-bordered w-100" id="attendance-crud">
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
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($value as $val)
                        <tr>
                            <td>{{$val->id}}</td>
                            <td>{{$val->user->name}}</td>
                            <td>{{$val->date}}</td>
                            <td>{{$val->description}}</td>
                            <td>{{$val->project}}</td>
                            <td>{{$val->task}}</td>
                            <td>{{$val->choose_time}}</td>
                            <td>@if($val->status==0)
                                    <span class=" p-2 m-1 badge bg-warning text-white">Pending</span>
                                @elseif($val->status==1)
                                    <span class=" p-2 m-1 badge bg-success text-white">Approved</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('attendance.destroy',$val->id) }}" method="POST">
                                    @role('user')
                                    @if($val->status==0)
                                        <a class="btn btn-primary"
                                           href="{{ route('attendance.edit',$val->id) }}">Edit</a>
                                    @endif
                                    @endrole
                                    @role('admin')
                                    <a class="btn btn-primary" href="{{ route('approve',$val->id) }}">Approve</a>
                                    @endrole
                                    @csrf
                                    @method('DELETE')
                                    @role('user')
                                    @if($val->status==0)
                                        <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Are you sure?')">Delete
                                        </button>
                                    @endif
                                    @endrole
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

@endsection

