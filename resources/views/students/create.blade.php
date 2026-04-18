@extends('layout')

@section('content')
    <h2>Add New Student</h2>

    @if ($errors->any())
        <div style="background: rgba(255, 107, 107, 0.2); color: #ff6b6b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ff6b6b;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf 

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Student ID</label>
            <input type="text" name="student_id" value="{{ old('student_id') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Full Name</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Course</label>
            <input type="text" name="course" value="{{ old('course') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Year Level</label>
            <input type="text" name="year_level" value="{{ old('year_level') }}">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom: 5px; font-weight: bold;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection