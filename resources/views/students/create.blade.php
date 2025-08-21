@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>ADD STUDENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>ADD NEW STUDENT</h2>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>NAME</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>EMAIL</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>AGE</label>
            <input type="number" name="age" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>COURSES</label>
            <select name="courses[]" class="form-control" multiple>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
            <small class="text-muted">اضغط Ctrl أو Command لتحديد أكثر من كورس</small>
        </div>
        <button type="submit" class="btn btn-success">SAVE</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">BACK</a>
    </form>
</div>
</body>
</html>
@endsection
