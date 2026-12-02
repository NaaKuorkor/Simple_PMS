@extends ('layouts.dashboard')

@section ('content')
    <div class="dashboard-grid">
        <section class="projects-section">
            <div class="projects-list">
                @forelse ($projects as $project)
                    <x-project-sticker :project="$project" />
                @empty
                    <p class="projects-empty">No projects yet. Create your first!</p>
                @endforelse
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
