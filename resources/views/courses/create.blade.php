@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Add Course</h1>

<form action="/courses" method="POST"
style="background:white;padding:25px;border-radius:8px;width:400px;">

@csrf

<div style="margin-bottom:15px;">
<label>Course Code</label><br>
<input type="text" name="course_code"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<div style="margin-bottom:15px;">
<label>Course Name</label><br>
<input type="text" name="course_name"
style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
</div>

<button style="
background:#1d3557;
color:white;
padding:10px 16px;
border:none;
border-radius:4px;
cursor:pointer;
">
Save Course
</button>

</form>

@endsection