<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <!-- Bootstrap 4 -->
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-4">Edit Task</h2>

    <a href="/" class="btn btn-secondary mb-3">← Back</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Task Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ $task->title }}"
                   required>
        </div>

        <div class="form-group">
            <label>Description (optional)</label>
            <textarea name="description"
                      class="form-control"
                      rows="3">{{ $task->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Task
        </button>
    </form>

</div>

</body>
</html>

