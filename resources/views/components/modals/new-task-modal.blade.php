<div
    x-show="showTaskWindow"
    x-cloak
    class="modal-container"
    x-on:close-modal.window="showTaskWindow = false"
    @keydown.escape.window="showTaskWindow = false"
>
    <div class="modal-overlay" @click="showTaskWindow = false"></div>
    <div class="modal-window">
        <x-retro-window title="Add Task" x-show="showTaskWindow" x-cloak>
            <h3 x-text="selectedProject?.project_title"></h3>

            @include ('partials.task_form', ['task' => new \App\Models\Task()])
        </x-retro-window>
    </div>
</div>
