<div>
    <form
        :action="{{$project->exists ? route('projects.update', $project):route('projects.store')}}"
        method="POST"
    >
        @if ($project->exists)
            @method ('PUT')
        @endif
        @csrf

        <div class="form-field">
            <label for="project_title" class="form-label">Title</label>
            <input
                type="text"
                name="project_title"
                id="project_title"
                class="form-input"
                required
                value="{{ old('project_title', $project->project_title)}}"
            />
        </div>

        <div class="form-field">
            <label for="description" class="form-label">Description</label>
            <input
                type="text"
                name="description"
                id="description"
                class="form-input"
                value="{{ old('description', $project->description)}}"
            />
        </div>
        <div class="form-field">
            <label for="start_date" class="form-label">Start Date</label>
            <input
                type="date"
                name="start_date"
                id="start_date"
                class="form-input"
                value="{{old('start_date', $project->start_date)}}"
            />
        </div>
        <div class="form-field">
            <label for="end_date" class="form-label">End Date</label>
            <input
                type="date"
                name="end_date"
                id="end_date"
                class="form-input"
                value="{{ old('end_date', $project->end_date)}}"
            />
        </div>
        <div class="form-field">
            <label for="status" name="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-input">
                <option
                    value="Pending"
                    @selected (old('status', $project->status) == 'Pending')
                >
                    Pending
                </option>
                <option
                    value="In Progress"
                    @selected (old('status', $project->status) == 'In Progress')
                >
                    In Progress
                </option>
                <option
                    value="Complete"
                    @selected (old('status', $project->status) == 'Complete')
                >
                    Complete
                </option>
            </select>
        </div>
        <div class="flex justify-center p-5">
            <x-retro-button type="submit" variant="lavender">
                "{{ $project->exists ? 'Save Changes' : 'Create Project'}}"
            </x-retro-button>
        </div>
    </form>
</div>
