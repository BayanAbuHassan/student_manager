@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>EDIT STUDENT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>EDIT STUDENT</h2>
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>NAME</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
        </div>
        <div class="mb-3">
            <label>EMAIL</label>
            <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
        </div>
        <div class="mb-3">
            <label>AGE</label>
            <input type="number" name="age" class="form-control" value="{{ $student->age }}" required>
        </div>
        <div class="mb-3">
            <label>COURSES</label>
            <select name="courses[]" class="form-control" multiple>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ $student->courses->contains($course->id) ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">اضغط Ctrl أو Command لتحديد أكثر من كورس</small>
        </div>
        <button type="submit" class="btn btn-success">UPDATE</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">BACK</a>
    </form>
</div>
</body>
</html>
@endsection
