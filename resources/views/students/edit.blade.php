<!DOCTYPE html>
<html>
<head>
    <title>EDIT STUDENT </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>EDIT STUDENT INFORMATION  </h2>
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>NAME</label>
                <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>EMAIL</label>
                <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>AGE</label>
                <input type="number" name="age" value="{{ $student->age }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">EDIT</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">BACK</a>
        </form>
    </div>
</body>
</html>
