@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>🎓 Student Dashboard</h2>

    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">+ Create Student</a>

    <form method="GET" action="{{ route('students.index') }}" class="mb-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search..." class="form-control w-25 d-inline">
        <button type="submit" class="btn btn-secondary">Search</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Class</th><th>Contact</th><th>Actions</th>
        </tr>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->age }}</td>
            <td>{{ $student->class }}</td>
            <td>{{ $student->contact }}</td>
            <td>
                <a href="{{ route('students.edit',$student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('students.destroy',$student->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $students->links() }}
</div>
@endsection
