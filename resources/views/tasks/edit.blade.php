<x-layout>
    <x-slot:title>
        Edit Task
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Edit Task</h1>

        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('PUT')

                    <div class="form-control w-full">
                        <textarea name="title" class="textarea textarea-bordered w-full resize-none @error('title') textarea-error @enderror"
                            rows="2" maxlength="255" required>{{ old('title', $task->title) }}</textarea>

                        @error('title')
                            <div class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-control w-full mt-3">
                        <textarea name="description" placeholder="Add a description (optional)"
                            class="textarea textarea-bordered w-full resize-none @error('description') textarea-error @enderror"
                            rows="3">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <div class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-4">
                        <label class="flex items-center gap-2">
                            <span class="text-sm">Due date</span>
                            <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                                class="input input-bordered input-sm">
                        </label>

                        <label class="flex items-center gap-2">
                            <span class="text-sm">Priority</span>
                            <select name="priority" class="select select-bordered select-sm">
                                <option value="low" @selected(old('priority', $task->priority?->value ?? 'medium') === 'low')>Low</option>
                                <option value="medium" @selected(old('priority', $task->priority?->value ?? 'medium') === 'medium')>Medium</option>
                                <option value="high" @selected(old('priority', $task->priority?->value ?? 'medium') === 'high')>High</option>
                            </select>
                        </label>
                    </div>

                    <div class="card-actions justify-between mt-4">
                        <a href="/" class="btn btn-ghost btn-sm">
                            Cancel
                        </a>

                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="completed" value="1" @checked($task->completed)
                                    class="checkbox checkbox-primary checkbox-sm">
                                <span class="text-sm">Completed</span>
                            </label>

                            <button type="submit" class="btn btn-primary btn-sm">
                                Update Task
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
