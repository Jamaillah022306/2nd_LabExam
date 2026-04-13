@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">All Students</h1>
        <p class="page-subtitle">Manage your student records</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary">＋ Add Student</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
                <th style="text-align:center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr>
                <td style="color:var(--muted);font-size:0.8rem">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="font-weight:600">{{ $student->name }}</td>
                <td style="color:var(--muted)">{{ $student->email }}</td>
                <td>{{ $student->course }}</td>
                <td style="text-align:center">
                    <span class="badge badge-year">
                        {{ ['1st Year','2nd Year','3rd Year','4th Year'][$student->year_level - 1] ?? 'Year '.$student->year_level }}
                    </span>
                </td>
                <td>
                    <div class="td-actions">
                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                              onsubmit="return confirm('Delete {{ $student->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <p>No students yet. Add your first one!</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection