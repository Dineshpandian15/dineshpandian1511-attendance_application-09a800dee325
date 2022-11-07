@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex flex-row justify-content-between m-2">
                    <div><h4 class="p-2 card-title">Attendance</h4></div>
                </div>
                <form action="{{route('date-range')}}" method="POST">
                    @csrf
                    <label for="from_date">From</label>
                    <input type="date" id="from_date" name="from_date"/>
                    <label for="to_date">To</label>
                    <input type="date" id="to_date" name="to_date"/>
                    <button type="submit" name="submit" class="btn btn-primary m-1">Search</button>
                    <a href="/attendance" class="btn btn-success m-1">Back</a>
                </form>
                <table class="table table-bordered w-100">
                    <thead>
                    <tr class="text-center">
                        <th>Date</th>
                        <th>Description</th>
                        <th>Project</th>
                        <th>Task</th>
                        <th>Choose Time</th>
                    </tr>
                    </thead>
                    @foreach($values as $value)
                        <tr>
                            <td>{{$value->date}}</td>
                            <td>{{$value->description}}</td>
                            <td>{{$value->project}}</td>
                            <td>{{$value->task}}</td>
                            <td>{{$value->choose_time}}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </main>
@endsection

