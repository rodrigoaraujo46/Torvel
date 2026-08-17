<x-layout>
    <x-slot:title>
        Home Feed
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Latest tasks</h1>

        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/tasks">
                    @csrf
                    <div class="form-control w-full">
                        <textarea name="title" placeholder="What's on your mind?"
                            class="textarea textarea-bordered w-full resize-none @error('title') textarea-error @enderror" rows="2"
                            maxlength="255" required>{{ old('title') }}</textarea>

                        @error('title')
                            <div class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-control w-full mt-3">
                        <textarea name="description" placeholder="Add a description (optional)"
                            class="textarea textarea-bordered w-full resize-none @error('description') textarea-error @enderror" rows="2">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-4">
                        <label class="flex items-center gap-2">
                            <span class="text-sm">Due date</span>
                            <input type="date" name="due_date" value="{{ old('due_date') }}"
                                class="input input-bordered input-sm">
                        </label>

                        <label class="flex items-center gap-2">
                            <span class="text-sm">Priority</span>
                            <select name="priority" class="select select-bordered select-sm">
                                <option value="low" @selected(old('priority', 'medium') === 'low')>Low</option>
                                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                                <option value="high" @selected(old('priority', 'medium') === 'high')>High</option>
                            </select>
                        </label>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="completed" value="1" @checked(old('completed'))
                                class="checkbox checkbox-primary checkbox-sm">
                            <span class="text-sm">Mark as completed</span>
                        </label>

                        <button type="submit" class="btn btn-primary btn-sm">
                            Create
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <form method="GET" action="/" class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <div class="flex flex-wrap items-center gap-4">
                    <label class="flex items-center gap-2">
                        <span class="text-sm">Search</span>
                        <input type="search" name="q" value="{{ $q }}" placeholder="Search tasks..."
                            class="input input-bordered input-sm w-48">
                    </label>

                    <label class="flex items-center gap-2">
                        <span class="text-sm">Sort</span>
                        <select name="sort" class="select select-bordered select-sm" onchange="this.form.submit()">
                            <option value="newest" @selected($sort === 'newest')>Newest first</option>
                            <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
                            <option value="due" @selected($sort === 'due')>Due soonest</option>
                            <option value="due_desc" @selected($sort === 'due_desc')>Due latest</option>
                            <option value="priority" @selected($sort === 'priority')>Priority (high first)</option>
                        </select>
                    </label>

                    <label class="flex items-center gap-2">
                        <span class="text-sm">Status</span>
                        <select name="status" class="select select-bordered select-sm" onchange="this.form.submit()">
                            <option value="all" @selected($status === 'all')>All</option>
                            <option value="done" @selected($status === 'done')>Completed</option>
                            <option value="pending" @selected($status === 'pending')>Not completed</option>
                        </select>
                    </label>

                    <button type="submit" class="btn btn-primary btn-sm">
                        Search
                    </button>

                    @if ($filtersApplied)
                        <a href="/" class="btn btn-ghost btn-sm">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($counts && $counts['total'] > 0)
            <div id="task-counts-card" class="card bg-base-100 shadow mt-8">
                <div class="card-body py-4">
                    <div class="flex items-center justify-between text-sm mb-2">
                        <span id="task-counts-text" class="text-base-content/70">{{ $counts['done'] }} of {{ $counts['total'] }} completed</span>
                        <span id="task-counts-percent" class="text-base-content/70">{{ round(($counts['done'] / $counts['total']) * 100) }}%</span>
                    </div>
                    <progress id="task-counts-progress" class="progress progress-primary w-full" value="{{ $counts['done'] }}"
                        max="{{ $counts['total'] }}"></progress>
                </div>
            </div>
        @endif

        @fragment('task-list')
            <div id="task-list" class="space-y-4 mt-8"
                data-has-more="{{ $tasks->hasMorePages() ? 'true' : 'false' }}"
                data-next-url="{{ $tasks->nextPageUrl() ?? '' }}">
                @forelse ($tasks as $task)
                    <x-task :task="$task" />
                @empty
                    @if ($tasks->currentPage() <= 1)
                        <div class="hero py-12">
                            <div class="hero-content text-center">
                                <div>
                                    <svg class="mx-auto h-12 w-12 opacity-30" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                        </path>
                                    </svg>
                                    <p class="mt-4 text-base-content/60">
                                        @if ($filtersApplied)
                                            No tasks match your filters.
                                        @else
                                            No tasks yet. Create a task!
                                        @endif
                                    </p>
                                    @if ($filtersApplied)
                                        <a href="/" class="btn btn-ghost btn-sm mt-2">
                                            Clear filters
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforelse
            </div>
        @endfragment

        <div id="load-more-sentinel" class="h-px mt-4"></div>
    </div>

    <template id="task-empty-template">
        <div class="hero py-12">
            <div class="hero-content text-center">
                <div>
                    <svg class="mx-auto h-12 w-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    <p class="mt-4 text-base-content/60">No tasks match your filters.</p>
                    <a href="/" class="btn btn-ghost btn-sm mt-2">
                        Clear filters
                    </a>
                </div>
            </div>
        </div>
    </template>
</x-layout>
