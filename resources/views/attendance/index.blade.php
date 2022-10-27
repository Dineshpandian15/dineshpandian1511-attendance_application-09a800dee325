@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex flex-row justify-content-between m-2">
                    <div><h4 class="p-2 card-title">Orders</h4></div>
                    <div><a class="btn btn-info btn-sm" href="">Create Entry</a></div>
                </div>

                <table class="table table-bordered w-100" id="order-crud">
                    <thead>
                    <tr class="text-center">
                        <th>Id</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Project</th>
                        <th>Task</th>
                        <th>Choose Time</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </main>

@endsection

