@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Courses</h1>

<div style="margin-bottom:20px;">

<a href="/courses/create"
style="
background:#1d3557;
color:white;
padding:8px 14px;
border-radius:4px;
text-decoration:none;
">
Add Course
</a>

</div>


<div style="
background:white;
border-radius:8px;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
overflow:hidden;
">

<table style="width:100%;border-collapse:collapse;">

<thead style="background:#f9fafb;">
<tr>

<th style="padding:14px;text-align:left;">
Course Code
</th>

<th style="padding:14px;text-align:left;">
Course Name
</th>

<th style="padding:14px;text-align:left;">
Action
</th>

</tr>
</thead>

<tbody>

@foreach($courses as $course)

<tr style="border-top:1px solid #eee;">

<td style="padding:14px;">
{{ $course->course_code }}
</td>

<td style="padding:14px;">
{{ $course->course_name }}
</td>

<td style="padding:14px;">

<a href="/courses/{{ $course->id }}/edit"
style="color:#1d3557;text-decoration:none;margin-right:10px;">
Edit
</a>

<form action="/courses/{{ $course->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button style="border:none;background:none;color:red;cursor:pointer;">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection