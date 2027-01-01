<div
    x-show="showProjectWindow"
    x-cloack
    class="modal-container"
    x-on:close-modal.window="showProjectWindow = false"
    @keydown.escape.window="showProjectWindow = false"
>
    <div class="modal-overlay" @click="showProjectWindow = false"></div>
    <div class="modal-window">
        <x-retro-window title="Add Project" x-show="showProjectWindow" x-cloak>
            @include ('partials.project_form', ['project' => new \App\Models\Project()])
        </x-retro-window>
    </div>
</div>
