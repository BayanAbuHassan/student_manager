@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Student Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2>STUDENT LIST </h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">ADD NEW STUDENT  </a>

       <table class="table table-bordered">
    <thead>
        <tr>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>AGE</th>
            <th>COURSES</th> {{-- العمود الجديد --}}
            <th>PROCEDURES</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->age }}</td>
                <td>
                    @if($student->courses->count() > 0)
                        {{ $student->courses->pluck('name')->join(', ') }}
                    @else
                        <em>No Courses</em>
                    @endif
                </td>
                <td>
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">EDIT</a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">DELETE</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

    </div>
</body>
</html>
@endsection
