<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <!-- Bootstrap 4 -->
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >
</head>
<body>

<div class="container mt-4">

    <h1 class="mb-4">My Tasks</h1>

    <a href="/tasks/create" class="btn btn-primary mb-3">Add New Task</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Title</th>
                <th>Created</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>

                <td>{{ $task->created_at->format('M d, Y') }}</td>

                <td>
                    @if($task->status === 'Completed')
                        <span class="badge badge-success">Completed</span>
                    @else
                        <span class="badge badge-warning">Pending</span>
                    @endif
                </td>

                <td>
                    <a href="/tasks/{{ $task->id }}/edit"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="/tasks/{{ $task->id }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this task?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

</body>
</html>

