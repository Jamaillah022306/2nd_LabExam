@extends('layouts.app')

@section('content')

<a href="{{ route('students.index') }}" class="back-link">← Back to list</a>

<div class="page-header" style="margin-bottom:1.5rem">
    <div>
        <h1 class="page-title">Student Details</h1>
        <p class="page-subtitle">Viewing record for {{ $student->name }}</p>
    </div>
    <div style="display:flex;gap:0.6rem">
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
              onsubmit="return confirm('Delete this student?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
</div>

<div class="card" style="max-width:580px">
    <table class="detail-table">
        <tr>
            <th>Name</th>
            <td style="font-weight:600">{{ $student->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td style="color:var(--muted)">{{ $student->email }}</td>
        </tr>
        <tr>
            <th>Course</th>
            <td>{{ $student->course }}</td>
        </tr>
        <tr>
            <th>Year Level</th>
            <td>{{ ['1st Year','2nd Year','3rd Year','4th Year'][$student->year_level - 1] ?? 'Year '.$student->year_level }}</td>
        </tr>
        <tr>
            <th>Date Added</th>
            <td style="color:var(--muted)">{{ $student->created_at->format('F d, Y') }}</td>
        </tr>
    </table>
</div>

@endsection 