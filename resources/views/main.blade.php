@extends ('layouts.dashboard')

@section ('content')
    <div
        class="dashboard-grid"
        x-data="{
        projects: [],
    loading: true,
    selectedProject: null,
    showTaskWindow: false,


    async loadDashboard(){
    try{
    const response = await window.axios.get('{{ route('dashboard.data')}}');

    this.projects = response.data.projects;
    }catch (error){
    console.error('Failed to load dashboard:', error);
    }finally {
    this.loading = false;
    }
    },

    async createTask(event) {
    const form = event.target;
console.log('Form action:', form.action);

    const formData = new FormData(form);

    try {
    const response = await window.axios.post(
    form.action, formData
    );

    if(response.data.status === 'success'){
    this.showTaskWindow = false;
    this.selectedProject = null;

    await this.loadDashboard();

    window.notyf.success('Task added successfully');
    }
    }catch (error) {
    console.error('Task creation failed:', error);

    window.notyf.error('Unable to create task. Please try again.');
    }
    },


    openTaskWindow(project) {
    this.selectedProject = project;
    this.showTaskWindow = true;
    },
    }"
        x-init="loadDashboard()"
    >
        <section class="projects-section">
            <div class="projects-list">
                <template x-for="project in projects" :key="project.project_id">
                    <x-sticky-note
                        ::style="{backgroundColor: project.color.code}"
                    >
                        <div class="project-card">
                            <h3 x-text="project.project_title"></h3>
                            <p x-text="project.description"></p>
                            <div class="project-card-footer">
                                <span>
                                    <span x-text="project.tasks_count"></span>
                                    Tasks
                                </span>
                                <x-retro-button
                                    variant="navy"
                                    type="button"
                                    @click="openTaskWindow(project)"
                                    >+</x-retro-button
                                >
                            </div>
                        </div>
                    </x-sticky-note>
                </template>

                <template x-if="!loading && projects.length === 0">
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

        <x-modals.new-task-modal />
        <x-modals.edit-task-modal />

        <x-modals.edit-project-modal />
    </div>

@endsection
