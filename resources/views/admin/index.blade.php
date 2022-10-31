@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex flex-row justify-content-between m-2">
                    <div><h4 class="p-2 card-title">User List</h4></div>
                </div>
                <table class="table table-bordered user-crud w-100">
                    <thead>
                    <tr class="text-center">
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User details</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </main>
@endsection
