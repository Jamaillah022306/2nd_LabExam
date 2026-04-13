@extends('layouts.app')

@section('content')

<a href="{{ route('students.index') }}" class="back-link">← Back to list</a>

<div class="page-header" style="margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Edit Student</h1>
        <p class="page-subtitle">Update the details for {{ $student->name }}</p>
    </div>
</div>

<div class="form-card" style="max-width:640px">
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name"
                       class="@error('name') is-invalid @enderror"
                       value="{{ old('name', $student->name) }}">
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       class="@error('email') is-invalid @enderror"
                       value="{{ old('email', $student->email) }}">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course"
                       class="@error('course') is-invalid @enderror"
                       value="{{ old('course', $student->course) }}">
                @error('course')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <select name="year_level" class="@error('year_level') is-invalid @enderror">
                    @for($i = 1; $i <= 4; $i++)
                        <option value="{{ $i }}" {{ old('year_level', $student->year_level) == $i ? 'selected' : '' }}>
                            Year {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('year_level')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="margin-top:0.5rem">
            <button type="submit" class="btn btn-primary btn-full">Update Student</button>
        </div>
    </form>
</div>

@endsection
