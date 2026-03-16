<!DOCTYPE html>
<html>
<head>

<title>University Portal</title>

<style>

body{
font-family: Arial;
background:#f4f6f8;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
background:white;
padding:40px;
border-radius:20px;
width:420px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
text-align:center;
}

.logo{
width:80px;
height:80px;
background:#1d3557;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
color:white;
font-size:30px;
}

h1{
margin-top:20px;
color:#1d3557;
}

.subtitle{
color:#777;
margin-bottom:30px;
}

input{
width:100%;
padding:15px;
margin-top:8px;
margin-bottom:20px;
border-radius:10px;
border:1px solid #ccc;
font-size:16px;
}

button{
width:100%;
padding:15px;
background:#1d3557;
border:none;
border-radius:10px;
color:white;
font-size:18px;
cursor:pointer;
}

button:hover{
background:#16324f;
}

.footer{
margin-top:20px;
font-size:14px;
color:#888;
}

</style>

</head>

<body>

<div class="card">

<div class="logo">🎓</div>

<h1>University Portal</h1>
<p class="subtitle">Student Management System</p>

@if(session('error'))
<p style="color:red">{{session('error')}}</p>
@endif

<form method="POST" action="/login">

@csrf

<label>Institutional Email</label>
<input type="email" name="email" placeholder="name@university.edu">

<label>Password</label>
<input type="password" name="password">

<button type="submit">Login</button>

</form>

<div class="footer">
<p>Need help? Contact IT Support</p>
<p>© 2023 University Academic Board</p>
</div>

</div>

</body>
</html>