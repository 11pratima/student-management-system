<!DOCTYPE html>
<html>
<head>

<title>EduDash</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>

body{
font-family: Arial, sans-serif;
margin:0;
background:#f4f6f8;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:220px;
background:#ffffff;
height:100vh;
padding:25px;
border-right:1px solid #e5e7eb;
}

.logo{
display:flex;
align-items:center;
gap:10px;
font-size:20px;
font-weight:600;
margin-bottom:40px;
}

.logo-icon{
width:36px;
height:36px;
border-radius:50%;
background:#1d3557;
display:flex;
align-items:center;
justify-content:center;
color:white;
}

.sidebar a{
display:block;
padding:10px 0;
text-decoration:none;
color:#444;
font-size:15px;
}

.sidebar a:hover{
color:#1d3557;
font-weight:600;
}

/* MAIN AREA */

.main{
flex:1;
}

/* TOPBAR */

.topbar{
background:white;
padding:15px 30px;
display:flex;
justify-content:flex-end;
align-items:center;
border-bottom:1px solid #e5e7eb;
}

.right-icons{
display:flex;
align-items:center;
gap:18px;
}

.profile{
width:36px;
height:36px;
border-radius:50%;
background:#3b9c7c;
display:flex;
align-items:center;
justify-content:center;
color:white;
}

.content{
padding:30px;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
<div class="logo-icon">🎓</div>
EduDash
</div>

<a href="/dashboard">Home</a>
<a href="/students">Students</a>
<a href="/courses">Courses</a>

</div>


<div class="main">

<div class="topbar">

<div></div>

<div class="right-icons">

<!-- Notification Bell -->

<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
fill="none" stroke="#555" stroke-width="2"
stroke-linecap="round" stroke-linejoin="round"
viewBox="0 0 24 24">

<path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 7h18s-3 0-3-7"></path>
<path d="M13.73 21a2 2 0 01-3.46 0"></path>

</svg>


<!-- Profile Avatar -->

<div class="profile">

<svg xmlns="http://www.w3.org/2000/svg"
width="18"
height="18"
fill="white"
viewBox="0 0 24 24">

<path d="M12 12c2.76 0 5-2.69 5-6s-2.24-6-5-6-5 2.69-5 6 2.24 6 5 6z"/>
<path d="M12 14c-4.41 0-8 2.24-8 5v3h16v-3c0-2.76-3.59-5-8-5z"/>

</svg>

</div>

</div>

</div>


<div class="content">

@yield('content')

</div>

</div>

</body>
</html>