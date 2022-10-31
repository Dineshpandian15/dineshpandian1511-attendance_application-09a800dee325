<div class="d-flex justify-content-center">
    <div class="p-1">
        @role('user')
        @if($value->status==0)
            <a class="btn btn-primary"
               href="{{ route('attendance.edit',$value->id) }}">Edit</a>
        @endif
        @endrole
    </div>
    @role('admin')
    <a class="btn btn-primary" href="{{ route('approve',$value->id) }}">Approve</a>
    @endrole
    <div class="p-1">
        <form action="{{ route('attendance.destroy',$value->id) }}" method="POST">
            @csrf
            @method('DELETE')
            @role('user')
            @if($value->status==0)
                <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Are you sure?')">Delete
                </button>
            @endif
            @endrole
        </form>
    </div>
</div>
