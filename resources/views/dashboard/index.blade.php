@extends('layouts.app')

@section('content')

<style>

.cards{
display:flex;
gap:25px;
margin-top:20px;
}

.card{
flex:1;
background:white;
padding:25px;
border-radius:16px;
display:flex;
align-items:center;
gap:20px;
box-shadow:0 6px 20px rgba(0,0,0,0.05);
}

.icon{
width:55px;
height:55px;
border-radius:12px;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
}

.students{
background:#eef2ff;
color:#4f46e5;
}

.courses{
background:#f4ecff;
color:#7c3aed;
}

.stat{
font-size:28px;
font-weight:700;
}

.student-box{
background:white;
margin-top:30px;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.05);
}

.student{
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 25px;
border-bottom:1px solid #eee;
}

.left{
display:flex;
align-items:center;
gap:15px;
}

.avatar{
width:45px;
height:45px;
border-radius:50%;
background:#d9d9d9;
}

.badge{
padding:6px 14px;
border-radius:20px;
font-size:13px;
}

.active{
background:#e8f7ed;
color:#1f9d55;
}

.pending{
background:#fff3e6;
color:#e67e22;
}

.report{
margin-top:30px;
background:linear-gradient(135deg,#5b63ff,#6c3df4);
padding:30px;
border-radius:20px;
color:white;
}

.report button{
margin-top:15px;
padding:12px 20px;
border:none;
border-radius:10px;
background:white;
color:#5b63ff;
font-weight:600;
cursor:pointer;
}

</style>


<h1>Welcome back, Admin</h1>
<p style="color:#777">Here's what's happening today.</p>


<div class="cards">

<div class="card">

<div class="icon students">👥</div>

<div>
<div>Total Students</div>
<div class="stat">{{ $students }}</div>
</div>

</div>


<div class="card">

<div class="icon courses">📘</div>

<div>
<div>Total Courses</div>
<div class="stat">{{ $courses }}</div>
</div>

</div>

</div>


<h2 style="margin-top:30px;">Latest Students</h2>


<div class="student-box">

@foreach($latestStudents as $student)

<div class="student">

<div class="left">

<div class="avatar"></div>

<div>
<strong>{{ $student->name }}</strong><br>
<span style="color:#777">{{ $student->course->course_name ?? '' }}</span>
</div>

</div>

<span class="badge active">Active</span>

</div>

@endforeach

</div>


<div class="report">

<h2>Generate Report</h2>

<p>Get detailed analytics for the current academic semester.</p>

<button>Download PDF</button>

</div>

@endsection