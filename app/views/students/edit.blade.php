@extends('layouts.master')

@section('content')
<h1>Edit Student</h1>

<form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
    <p>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ $student['name'] }}" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" value="{{ $student['email'] }}" required>
    </p>

    <p>
        <label>Course</label><br>
        <input type="text" name="course" value="{{ $student['course'] }}" required>
    </p>

    <button type="submit" class="btn btn-edit">Update</button>
    <a href="index.php">Cancel</a>
</form>
@endsection
