@extends('layout')

@section('content')
    <h2>Student Details</h2>

    <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 10px; border: 1px solid rgba(147, 174, 202, 0.2); margin-bottom: 20px;">
        <p><strong>Student ID:</strong> <span style="color:#bed1e3;">{{ $student->student_id }}</span></p>
        <p><strong>Full Name:</strong> <span style="color:#bed1e3;">{{ $student->full_name }}</span></p>
        <p><strong>Course:</strong> <span style="color:#bed1e3;">{{ $student->course }}</span></p>
        <p><strong>Year Level:</strong> <span style="color:#bed1e3;">{{ $student->year_level }}</span></p>
        <p><strong>Email Address:</strong> <span style="color:#bed1e3;">{{ $student->email }}</span></p>
        <p><strong>Date Added:</strong> <span style="color:#bed1e3;">{{ $student->created_at->format('M d, Y - h:i A') }}</span></p>
    </div>

    <div style="display: flex; gap: 10px;">
        <a href="{{ route('students.index') }}" class="btn btn-secondary">← Back to List</a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Edit Record</a>
    </div>
@endsection