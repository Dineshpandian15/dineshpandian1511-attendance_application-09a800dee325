@extends('layouts.master')
@section('content')
    <main id="main" class="main">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Enter your details</h5>

                <!-- General Form Elements -->
                <form action="{{route('attendance.update',$value->id)}}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <label for="inputTime" class="col-sm-2 col-form-label">Date</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control start_time" name="date" value="{{$value->date}}">
                            @error('date')
                            <p style="color: red;font-size: 1vw">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="description"
                                  placeholder="enter description">{{$value->description}}</textarea>
                        @error('description')
                        <p style="color: red;font-size: 1vw">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="project" class="form-label">Project</label>
                        <input type="text" name="project" class="form-control" id="project"
                               placeholder="enter project" value="{{$value->project}}">
                        @error('project')
                        <p style="color: red;font-size: 1vw">{{$message}}</p>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="task" class="form-label">Task</label>
                        <input type="text" name="task" class="form-control" id="task" placeholder="enter task" value="{{$value->task}}">
                        @error('task')
                        <p style="color: red;font-size: 1vw">{{$message}}</p>
                        @enderror
                    </div>
                    <label for="choose_time">Time</label>
                    <select name="choose_time" id="choose_time">
                        <option value="1hr">1hr</option>
                        <option value="2hr">2hr</option>
                        <option value="2hr">3hr</option>
                        <option value="4hr">4hr</option>
                    </select>
                    @error('choose_time')
                    <p style="color: red;font-size: 1vw">{{$message}}</p>
                    @enderror

                    <div class="row mb-3">
                        <div class="col-sm-10 text-center">
                            <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                        </div>
                    </div>
                </form><!-- End General Form Elements -->

            </div>
        </div>
    </main>

@endsection

