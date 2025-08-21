@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>EDIT COURSE</h2>
        <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>NAME</label>
                <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
            </div>
            <div class="mb-3">
                <label>DESCRIPTION</label>
                <textarea name="description" class="form-control">{{ $course->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">UPDATE</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">BACK</a>
        </form>
    </div>
</body>
</html>
@endsection
