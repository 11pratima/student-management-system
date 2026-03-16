@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">Student List</h1>

<div style="margin-bottom:20px;display:flex;gap:10px;align-items:center;">

<input type="text"
placeholder="Search by name or ID"
style="padding:8px;border:1px solid #ccc;border-radius:4px;">

<button style="
background:#1d3557;
color:white;
border:none;
padding:8px 14px;
border-radius:4px;
cursor:pointer;
">
Search
</button>

<a href="/students/create"
style="
margin-left:auto;
background:#1d3557;
color:white;
padding:8px 14px;
border-radius:4px;
text-decoration:none;
">
Add Student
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
<th style="padding:14px;text-align:left;">Name</th>
<th style="padding:14px;text-align:left;">Email</th>
<th style="padding:14px;text-align:left;">Student ID</th>
<th style="padding:14px;text-align:left;">Course</th>
<th style="padding:14px;text-align:left;">Action</th>
</tr>
</thead>

<tbody>

@foreach($students as $student)

<tr style="border-top:1px solid #eee;">

<td style="padding:14px;">
{{ $student->name }}
</td>

<td style="padding:14px;">
{{ $student->email }}
</td>

<td style="padding:14px;">
{{ $student->student_id }}
</td>

<td style="padding:14px;">
{{ $student->course->course_name ?? 'N/A' }}
</td>

<td style="padding:14px;">

<a href="/students/{{ $student->id }}/edit"
style="color:#1d3557;text-decoration:none;margin-right:10px;">
Edit
</a>

<form action="/students/{{ $student->id }}" method="POST" style="display:inline;">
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