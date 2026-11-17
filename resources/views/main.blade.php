@extends ('layouts.dashboard')

@section ('content')
    <div class="dashboard-grid">
        <section class="projects-section"></section>
        <section class="tasks-section">
            <x-pending-task-list isEmpty />
        </section>
    </div>

@endsection
