@extends ('layouts.app')

@section ('content')
<div>
    <div
        x-data="
            {
                showNewProject: false;
            }
        "
    >
        <x-retro-button title="+" colour="primary" />
        <div
            class="retro-modal"
            x-show="showNewProject"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="showNewProject = false"
        >
            <div class="modal-overlay" @click="showNewProject = false"></div>
            <x-retro-window title="Create New Project" color="rose">
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf

                    <label for="project_title">Title</label>
                    <input
                        type="text"
                        name="project_title"
                        id="project_title"
                        required
                        value="{{ old('project_title')}}"
                    />

                    <label for="description">Description</label>
                    <input
                        type="text"
                        name="description"
                        id="description"
                        value="{{ old('description')}}"
                    />

                    <label for="start_date">Start Date</label>
                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        value="{{ old('start_date)}}" />

                        <label for="end_date">End Date</label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date')}}"/>

                        <label for="status" name="status">Status</label>
                        <select id="status" name="status">
                            <option value="Pending" @selected(old('status')== 'Pending')>Pending</option>
                            <option value="In Progress" @selected(old('status')=='In Progress')>In Progress</option>
                            <option value="Complete" @selected(old('status')== 'Complete')>Complete</option>
                        </select>

                        <button type="submit">Create Project</button>
                    </form>
                </x-retro-window>
            </div>
        </div>
    </div>
@endsection

"
                    />
