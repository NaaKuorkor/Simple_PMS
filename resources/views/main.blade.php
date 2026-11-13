@extends ('layouts.dashboard')

@section ('content')
    <div>
        <button>
            <a href="{{ route('projects.create')}}">Create Project</a>
        </button>
    </div>

@endsection
