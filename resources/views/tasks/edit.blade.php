<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-3 text-dark mb-0">
                <i class="bi bi-pencil me-2"></i> {{ __('Edit Task') }}
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Card -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">Task Title</label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       value="{{ old('title', $task->title) }}"
                                       class="form-control rounded-3 @error('title') is-invalid @enderror"
                                       placeholder="Enter task title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea name="description"
                                          id="description"
                                          rows="3"
                                          class="form-control rounded-3 @error('description') is-invalid @enderror"
                                          placeholder="Enter task description">{{ old('description', $task->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select name="status" id="status"
                                        class="form-select rounded-3 @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="done" {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>Done</option>
                                    <option value="urgent" {{ old('status', $task->status) === 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Due Date -->
                            <div class="mb-3">
                                <label for="due_date" class="form-label fw-semibold">Due Date</label>
                                <input type="date"
                                       name="due_date"
                                       id="due_date"
                                       value="{{ old('due_date', $task->due_date) }}"
                                       class="form-control rounded-3 @error('due_date') is-invalid @enderror">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-3">
                                    <i class="bi bi-arrow-left me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary rounded-3 px-4">
                                    <i class="bi bi-save me-1"></i> Update Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- End Card -->
            </div>
        </div>
    </div>
</x-app-layout>
