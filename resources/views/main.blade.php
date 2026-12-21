@extends ('layouts.dashboard')

@section ('content')
    <div class="dashboard-grid">
        <section class="projects-section">
            <div class="projects-list" x-data>
                <template x-for="project in projects" :key="project.project_id">
                    <x-sticky-note>
                        <div class="project-card">
                            <h3 x-text="project.project_title"></h3>
                            <p x-text="project.description"></p>
                            <div class="project-card-footer">
                                <span>
                                    <span x-text="projects.tasks_count"></span>
                                    Tasks
                                </span>
                                <button type="button">+</button>
                            </div>
                        </div>
                    </x-sticky-note>
                </template>

                <template x-if="projects.length === 0">
                    <p class="projects-empty">What are you waiting for? Get yourself to work!</p>
                </template>
            </div>
            <div>
                <x-retro-button>
                    <span aria-hidden="true" class="text-xl">+</span>
                </x-retro-button>
            </div>
        </section>
        <section class="tasks-section">
            <x-pending-task-list isEmpty />
        </section>
    </div>

@endsection
