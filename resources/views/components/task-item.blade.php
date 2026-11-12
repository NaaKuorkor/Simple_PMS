@props ([
'title',
'project' => null,
'completed' => false
])

<div>
    <label {{ $attributes->class(['task-item']) }}>
        <input
            type="checkbox"
            class="task-item-checkbox"
            @checked ($completed)
        />
        <span class="task-item-details">
            <span class="task-item-title"> {{ $title }} </span>

            @if ($project)
                <span class="task-item-project"> {{ $project }} </span>
            @endif
        </span>
    </label>
</div>
