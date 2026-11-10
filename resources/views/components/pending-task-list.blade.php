@props ([
    'title' => 'Pending Tasks',
    'viewAllUrl' => null,
    'isEmpty' => false
])

<div {{ $attributes->class(['pending-task-list'])}}>
    <header class="pending-task-list-header">
        <div vlass="pending-task-list-heading">
            <span class="pending-task-list-icon" aria-hidden="true">
                &#9638;
            </span>
            <h2>{{ $title }}</h2>
        </div>

        @if ($viewAllUrl)
            <a href="{{ $viewAllUrl }}" class="pending-tadl-list-link">
                View All
            </a>
        @endif
    </header>
    <div class="pending-task-list-body">
        @if ($isEmpty)
            <p class="pending-task-list-empty">You're all caught up! No pending tasks.</p>
        @else
            {{ $slot }}
        @endif
    </div>
</div>
