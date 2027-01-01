<div>
    <form
        :action="selectedProject
            ? '/tasks/' + selectedProject.id + '/store'
            : ''"
        @submit.prevent="createTask($event)"
        method="POST"
    >
        @if ($task->exists)
            @method ('PUT')
        @endif
        @csrf
        <div class="form-field">
            <label for="task_desc" class="form-label">Task</label>
            <input
                type="text"
                id="task_desc"
                name="task_desc"
                class="form-input"
                required
                value={{ old('task_desc', $task->task_desc)}}
            />
        </div>

        <div class="form-field">
            <label for="status" class="form-label">Status</label>
            <select id="status" class="form-input" name="status">
                <option
                    value="Pending"
                    @selected (old('status', $task->status) == 'Pending')
                >
                    Pending
                </option>
                <option
                    value="In Progress"
                    @selected (old('status', $task->status) == 'In Progress')
                >
                    In Progress
                </option>
                <option
                    value="Complete"
                    @selected (old('status', $task->status) == 'Complete')
                >
                    Complete
                </option>
            </select>
        </div>

        <div class="flex justify-center p-5">
            <x-retro-button type="submit" variant="lavender">
                {{ $task->exists ? 'Save changes' : 'Add'}}
            </x-retro-button>
        </div>
    </form>
</div>
