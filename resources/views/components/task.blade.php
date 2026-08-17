@props(['task'])

<div class="card bg-base-100 shadow">
    <div class="card-body">
        <div class="flex space-x-3">
            @if ($task->user)
                <div class="avatar">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/{{ urlencode($task->user->email) }}"
                            alt="{{ $task->user->name }}'s avatar" class="rounded-full" />
                    </div>
                </div>
            @else
                <div class="avatar placeholder">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                            alt="Anonymous User" class="rounded-full" />
                    </div>
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <div class="flex justify-between w-full">
                    <div class="flex items-center gap-1">
                        <span class="text-sm font-semibold">{{ $task->user ? $task->user->name : 'Anonymous' }}</span>
                        <span class="text-base-content/60">·</span>
                        <span class="text-sm text-base-content/60">{{ $task->created_at->diffForHumans() }}</span>
                        @if ($task->updated_at->gt($task->created_at->addSeconds(5)))
                            <span class="text-base-content/60">·</span>
                            <span class="text-sm text-base-content/60 italic">edited</span>
                        @endif
                    </div>

                    @can('update', $task)
                        <div class="flex gap-1">
                            <a href="/tasks/{{ $task->id }}/edit" class="btn btn-ghost btn-xs">
                                Edit
                            </a>
                            <form method="POST" action="/tasks/{{ $task->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this task?')"
                                    class="btn btn-ghost btn-xs text-error">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
                <div class="flex items-center gap-2 mt-1">
                    @can('update', $task)
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="inline-flex"
                            data-toggle-task>
                            @csrf
                            <input type="checkbox" name="completed" value="1" @checked($task->completed)
                                onchange="this.form.submit()" class="checkbox checkbox-sm">
                        </form>
                    @endcan

                    <p class="{{ $task->completed ? 'line-through text-base-content/50' : '' }}">{{ $task->title }}</p>

                    @if ($task->priority)
                        <span class="badge badge-sm {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span>
                    @endif

                    @if ($task->completed)
                        <span class="badge badge-success badge-sm">Completed</span>
                    @endif
                </div>

                @if ($task->due_date)
                    <p class="mt-1 text-sm {{ $task->isOverdue() ? 'text-error font-medium' : 'text-base-content/60' }}">
                        📅 {{ $task->due_date->format('M j, Y') }}
                        @if ($task->isOverdue())
                            · Overdue
                        @endif
                    </p>
                @endif

                @if ($task->description)
                    <p class="mt-1 text-base-content/70">{{ $task->description }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
