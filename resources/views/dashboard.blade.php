<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-3 text-dark mb-0">
                <i class="bi bi-speedometer2 me-2"></i> {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="container py-4">

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Tasks Card -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center px-4 py-3">
                <h5 class="fw-semibold mb-0"><i class="bi bi-list-task me-2"></i> My Tasks</h5>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-repeat"></i> Refresh
                </a>
            </div>

            @if ($tasks->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach ($tasks as $task)
                        <li class="list-group-item d-flex justify-content-between align-items-start px-4 py-3">
                            <div>
                                <!-- Status Icon -->
                                @if ($task->status === 'done')
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                @elseif($task->status === 'pending')
                                    <i class="bi bi-hourglass-split text-warning me-2"></i>
                                @else
                                    <i class="bi bi-exclamation-circle-fill text-danger me-2"></i>
                                @endif

                                <!-- Task Title + Description -->
                                <div class="fw-semibold">{{ $task->title }}</div>
                                <small class="text-muted">{{ $task->description }}</small>
                            </div>

                            <div class="d-flex align-items-center">
                                <!-- Status Badge -->
                                @if ($task->status === 'done')
                                    <span class="badge bg-success me-3">Done</span>
                                @elseif($task->status === 'pending')
                                    <span class="badge bg-warning text-dark me-3">Pending</span>
                                @else
                                    <span class="badge bg-danger me-3">Urgent</span>
                                @endif

                                <!-- Edit + Delete -->
                                <a href="{{ route('tasks.edit', $task->id) }}" class="text-primary me-2">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 m-0"
                                        onclick="return confirm('Are you sure you want to delete this task?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    No tasks yet. <br> Click the <b>+</b> button to add a task.
                </div>
            @endif
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('tasks.create') }}" class="btn btn-primary rounded-circle shadow-lg position-fixed"
        style="bottom: 30px; right: 30px; width:65px; height:65px; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
        <i class="bi bi-plus-lg"></i>
    </a>
</x-app-layout>
