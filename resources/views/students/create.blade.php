@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Add Student</h1>

<form action="/students" method="POST"
style="background:white;padding:25px;border-radius:8px;width:450px;">

@csrf

<div style="margin-bottom:15px;">
<label>Name</label><br>
<input type="text" name="name"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<div style="margin-bottom:15px;">
<label>Email</label><br>
<input type="email" name="email"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<div style="margin-bottom:15px;">
<label>Student ID</label><br>
<input type="text" name="student_id"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<div style="margin-bottom:15px;">
<label>Course ID</label><br>
<input type="number" name="course_id"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<button
style="
background:#1d3557;
color:white;
padding:10px 16px;
border:none;
border-radius:4px;
cursor:pointer;
">
Save Student
</button>

</form>

@endsection