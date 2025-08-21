@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>{{ isset($student) ? 'Edit Student' : 'Create Student' }}</h2>

    <form action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}" method="POST">
        @csrf
        @if(isset($student))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" value="{{ old('age', $student->age ?? '') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Class</label>
            <input type="text" name="class" value="{{ old('class', $student->class ?? '') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contact</label>
            <input type="text" name="contact" value="{{ old('contact', $student->contact ?? '') }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-{{ isset($student) ? 'primary' : 'success' }}">
            {{ isset($student) ? 'Update' : 'Save' }}
        </button>
    </form>
</div>
@endsection
