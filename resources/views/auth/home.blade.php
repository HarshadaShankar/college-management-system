<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>College RBAC</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{

background:#f5f7fb;
color:#1e293b;

}

/*================ NAVBAR ================*/

header{

position:fixed;
top:0;
left:0;
width:100%;
padding:18px 8%;
background:rgba(255,255,255,.9);
backdrop-filter:blur(15px);
display:flex;
justify-content:space-between;
align-items:center;
z-index:1000;
box-shadow:0 5px 20px rgba(0,0,0,.05);

}

.logo{

font-size:28px;
font-weight:700;
color:#2563eb;

}

.logo i{

margin-right:8px;

}

nav a{

text-decoration:none;
margin-left:35px;
font-weight:500;
color:#334155;
transition:.3s;

}

nav a:hover{

color:#2563eb;

}

/*================ HERO ================*/

.hero{

display:flex;
justify-content:space-between;
align-items:center;
padding:150px 8% 100px;
min-height:100vh;

background:

linear-gradient(135deg,#2563eb,#4f46e5);

color:white;

}

.hero-content{

max-width:600px;

}

.hero-content span{

background:rgba(255,255,255,.2);
padding:8px 18px;
border-radius:30px;
font-size:14px;

}

.hero-content h1{

font-size:58px;
margin:25px 0;
line-height:1.1;

}

.hero-content p{

font-size:18px;
line-height:1.8;
opacity:.9;

}

.hero-buttons{

margin-top:40px;

display:flex;
gap:20px;

}

.btn{

padding:15px 35px;

border-radius:50px;

text-decoration:none;

font-weight:600;

transition:.3s;

}

.btn-primary{

background:white;

color:#2563eb;

}

.btn-primary:hover{

transform:translateY(-5px);

}

.btn-outline{

border:2px solid white;

color:white;

}

.btn-outline:hover{

background:white;

color:#2563eb;

}

.hero-image{

position:relative;

}

.circle{

width:450px;

height:450px;

background:rgba(255,255,255,.15);

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

animation:float 4s ease-in-out infinite;

}

.circle i{

font-size:180px;

color:white;

}

@keyframes float{

0%{transform:translateY(0);}

50%{transform:translateY(-20px);}

100%{transform:translateY(0);}

}

/*================ STATS ================*/

.stats{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:25px;

padding:80px 8%;

margin-top:-70px;

}

.stat{

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 15px 40px rgba(0,0,0,.08);

text-align:center;

}

.stat h2{

font-size:40px;

color:#2563eb;

}

.stat p{

margin-top:10px;

color:#64748b;

}

/*================ FEATURES ================*/

.features{

padding:100px 8%;

text-align:center;

}

.section-title{

font-size:42px;

margin-bottom:20px;

}

.section-sub{

color:#64748b;

margin-bottom:60px;

}

.feature-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:30px;

}

.feature{

background:white;

padding:40px;

border-radius:20px;

transition:.4s;

box-shadow:0 10px 25px rgba(0,0,0,.06);

}

.feature:hover{

transform:translateY(-10px);

}

.feature i{

font-size:50px;

color:#2563eb;

margin-bottom:20px;

}

.feature h3{

margin-bottom:15px;

}

/*============== LOGIN PORTALS ==============*/

.portals{

padding:100px 8%;

background:#eef4ff;

}

.portal-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:30px;

margin-top:60px;

}

.portal{

background:white;

padding:45px;

border-radius:25px;

text-align:center;

transition:.4s;

box-shadow:0 15px 35px rgba(0,0,0,.08);

}

.portal:hover{

transform:translateY(-12px);

}

.portal i{

font-size:65px;

color:#2563eb;

margin-bottom:25px;

}

.portal h3{

margin-bottom:15px;

}

.portal p{

color:#64748b;

margin-bottom:30px;

}

.portal a{

display:inline-block;

padding:14px 30px;

background:#2563eb;

color:white;

border-radius:40px;

text-decoration:none;

font-weight:600;

transition:.3s;

}

.portal a:hover{

background:#1d4ed8;

}

</style>

</head>

<body>

<header>

<div class="logo">

<i class="fa-solid fa-graduation-cap"></i>

College RBAC

</div>

<nav>

<a href="#">Home</a>

<a href="#">Features</a>

<a href="#">Portals</a>

<a href="#">Contact</a>

</nav>

</header>

<section class="hero">

<div class="hero-content">

<span>Enterprise College Management Platform</span>

<h1>Manage Your Entire College From One Dashboard</h1>

<p>

A modern Role Based Access Control system for Management, Staff and Students built using Laravel.

</p>

<div class="hero-buttons">

<a href="/student/register" class="btn btn-primary">

Student Register

</a>

<a href="#portal" class="btn btn-outline">

Explore

</a>

</div>

</div>

<div class="hero-image">

<div class="circle">

<i class="fa-solid fa-building-columns"></i>

</div>

</div>

</section>

<section class="stats">

<div class="stat">

<h2>{{ $studentCount ?? '500+' }}</h2>

<p>Students</p>

</div>

<div class="stat">

<h2>{{ $staffCount ?? '40+' }}</h2>

<p>Faculty</p>

</div>

<div class="stat">

<h2>{{ $courseCount ?? '25+' }}</h2>

<p>Courses</p>

</div>

<div class="stat">

<h2>{{ $departmentCount ?? '10+' }}</h2>

<p>Departments</p>

</div>

</section>

<section class="features">

<h2 class="section-title">Why Choose College RBAC?</h2>

<p class="section-sub">

Everything you need to manage your institution efficiently.

</p>

<div class="feature-grid">

<div class="feature">
<i class="fa-solid fa-user-shield"></i>
<h3>Secure Authentication</h3>
<p>Role based login with enterprise security.</p>
</div>

<div class="feature">
<i class="fa-solid fa-users"></i>
<h3>Student Management</h3>
<p>Complete student lifecycle management.</p>
</div>

<div class="feature">
<i class="fa-solid fa-book"></i>
<h3>Course Management</h3>
<p>Departments, courses and faculty allocation.</p>
</div>

</div>

</section>

<section class="portals" id="portal">

<h2 class="section-title">Login Portals</h2>

<div class="portal-grid">

<div class="portal">

<i class="fa-solid fa-user-tie"></i>

<h3>Administrator</h3>

<p>Manage complete college system.</p>

<a href="/admin/login">Login</a>

</div>

<div class="portal">

<i class="fa-solid fa-chalkboard-user"></i>

<h3>Staff</h3>

<p>Attendance, Courses and Marks.</p>

<a href="/staff/login">Login</a>

</div>

<div class="portal">

<i class="fa-solid fa-user-graduate"></i>

<h3>Student</h3>

<p>Attendance, Results and Profile.</p>

<a href="/student/login">Login</a>

</div>

</div>

</section>

</body>

</html>