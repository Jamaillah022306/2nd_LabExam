@extends('layouts.app')

@section('content')

<a href="{{ route('students.index') }}" class="back-link">← Back to list</a>

<div class="page-header" style="margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Add Student</h1>
        <p class="page-subtitle">Fill in the details below</p>
    </div>
</div>

<div class="form-card" style="max-width:640px">
    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name"
                       class="@error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="e.g. Juan dela Cruz">
                @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       class="@error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="e.g. juan@school.edu">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course"
                       class="@error('course') is-invalid @enderror"
                       value="{{ old('course') }}"
                       placeholder="e.g. BSIT">
                @error('course')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <select name="year_level" class="@error('year_level') is-invalid @enderror">
                    <option value="">— Select Year —</option>
                    @for($i = 1; $i <= 4; $i++)
                        <option value="{{ $i }}" {{ old('year_level') == $i ? 'selected' : '' }}>
                            {{ ['1st Year','2nd Year','3rd Year','4th Year'][$i - 1] ?? 'Year '.$i}}
                        </option>
                    @endfor
                </select>
                @error('year_level')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="margin-top:0.5rem">
            <button type="submit" class="btn btn-primary btn-full">Save Student</button>
        </div>
    </form>
</div>

@endsection
