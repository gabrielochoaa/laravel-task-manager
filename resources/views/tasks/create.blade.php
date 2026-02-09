<!DOCTYPE html>
<html>
<head>
    <title>Add Task</title>

    <!-- Bootstrap 4 -->
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-4">Add New Task</h2>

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

    <form action="/tasks" method="POST">
        @csrf

        <div class="form-group">
            <label>Task Title</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   placeholder="Enter task title"
                   required>
        </div>

        <div class="form-group">
            <label>Description (optional)</label>
            <textarea name="description"
                      class="form-control"
                      rows="3"
                      placeholder="Enter description"></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Save Task
        </button>
    </form>

</div>

</body>
</html>

