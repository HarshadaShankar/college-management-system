<!DOCTYPE html>
<html>

<head>

<title>Student Register</title>


<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}


body{

height:100vh;

background:linear-gradient(135deg,#0ea5e9,#0369a1);

display:flex;
justify-content:center;
align-items:center;

}



.register{

width:500px;

background:white;

padding:45px;

border-radius:25px;

box-shadow:0 20px 50px rgba(0,0,0,.4);

}



h2{

text-align:center;
margin-bottom:25px;

color:#1e293b;

}



.input{

margin-bottom:18px;

}


label{

font-weight:600;
display:block;
margin-bottom:7px;

}



input{

width:100%;

padding:13px;

border-radius:10px;

border:1px solid #cbd5e1;

outline:none;

}



input:focus{

border-color:#0ea5e9;

}



button{

width:100%;

padding:14px;

border:none;

border-radius:12px;

background:#0ea5e9;

color:white;

font-size:18px;

cursor:pointer;

}



button:hover{

background:#0284c7;

}



.login{

text-align:center;

margin-top:20px;

}


.login a{

color:#0284c7;
text-decoration:none;

}


.error{

color:red;
margin-bottom:10px;

}


</style>


</head>



<body>



<div class="register">


<h2>
Student Registration
</h2>



@if($errors->any())

<div class="error">

{{ $errors->first() }}

</div>

@endif




<form method="POST" action="/student/register">

@csrf



<div class="input">

<label>Name</label>

<input 
type="text"
name="name"
placeholder="Student name"
required>

</div>



<div class="input">

<label>Email</label>

<input 
type="email"
name="email"
placeholder="Email"
required>

</div>




<div class="input">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Password"
required>

</div>



<div class="input">

<label>Confirm Password</label>

<input
type="password"
name="password_confirmation"
placeholder="Confirm password"
required>

</div>



<button>

Register

</button>



</form>




<div class="login">


Already have account?

<a href="{{route('student.login')}}">
Login
</a>


</div>


</div>



</body>

</html>