<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,sans-serif;
}

body{

height:100vh;
display:flex;
justify-content:center;
align-items:center;

background:linear-gradient(135deg,#0F172A,#2563EB,#38BDF8);

overflow:hidden;

}

.background-circle{

position:absolute;
border-radius:50%;
filter:blur(80px);
opacity:.4;

}

.c1{
width:300px;
height:300px;
background:#60A5FA;
top:-80px;
left:-80px;
}

.c2{
width:350px;
height:350px;
background:#2563EB;
bottom:-100px;
right:-100px;
}

.container{

width:950px;
height:560px;

background:#fff;

border-radius:20px;

display:flex;

overflow:hidden;

box-shadow:0 30px 60px rgba(0,0,0,.25);

}

.left{

width:50%;

background:linear-gradient(135deg,#2563EB,#0F172A);

color:white;

display:flex;
flex-direction:column;
justify-content:center;
align-items:center;

padding:60px;

}

.left h1{

font-size:40px;
margin-bottom:15px;

}

.left p{

font-size:16px;
line-height:28px;
text-align:center;

opacity:.9;

}

.left i{

font-size:90px;

margin-bottom:30px;

}

.right{

width:50%;

display:flex;
justify-content:center;
align-items:center;

padding:40px;

}

.form-box{

width:100%;

max-width:360px;

}

.form-box h2{

margin-bottom:30px;
color:#0F172A;

}

.input-group{

margin-bottom:20px;

position:relative;

}

.input-group i{

position:absolute;

left:15px;
top:15px;

color:#64748B;

}

.input-group input{

width:100%;

padding:14px 15px 14px 45px;

border:1px solid #CBD5E1;

border-radius:10px;

font-size:15px;

outline:none;

transition:.3s;

}

.input-group input:focus{

border-color:#2563EB;

}

.btn{

width:100%;

padding:14px;

border:none;

background:#2563EB;

color:white;

font-size:16px;

border-radius:10px;

cursor:pointer;

transition:.3s;

}

.btn:hover{

background:#1D4ED8;

}

.bottom{

margin-top:20px;

text-align:center;

}

.bottom a{

text-decoration:none;

color:#2563EB;

font-weight:600;

}

.error{

color:red;

font-size:13px;

margin-top:5px;

}

    </style>

</head>

<body>

<div class="background-circle c1"></div>

<div class="background-circle c2"></div>

<div class="container">

<div class="left">

<i class="fas fa-user-shield"></i>

<h1>RBAC System</h1>

<p>

Secure Authentication<br>

Manage Users, Roles & Permissions<br>

Modern Role Based Access Control

</p>

</div>

<div class="right">

@yield('content')

</div>

</div>

</body>
</html>