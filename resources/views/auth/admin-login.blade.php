<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}


body{
    height:100vh;
    background:linear-gradient(135deg,
                    #dbeafe,
                    #eff6ff);
    display:flex;
    justify-content:center;
    align-items:center;
}


/* main container */

.login-container{
    width:900px;
    height:520px;
    background:white;
    border-radius:25px;
    overflow:hidden;
    display:flex;
    box-shadow:0 20px 50px rgba(0,0,0,.4);
}



/* left side */

.left{

    width:50%;
    background:linear-gradient(
    160deg,
    #2563eb,
    #1e40af
    );

    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px;
}


.left h1{

    font-size:42px;
    margin-bottom:20px;

}


.left p{

    text-align:center;
    line-height:1.6;
    opacity:.9;

}



.icon{

    font-size:90px;
    margin-bottom:20px;

}



/* right side */


.right{

    width:50%;
    padding:60px 50px;

}


.right h2{

    font-size:32px;
    color:#1e293b;
    margin-bottom:10px;

}


.subtitle{

    color:#64748b;
    margin-bottom:35px;

}



/* inputs */


.input-box{

    margin-bottom:20px;

}


.input-box label{

    display:block;
    margin-bottom:8px;
    color:#334155;
    font-weight:600;

}


.input-box input{

    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    outline:none;
    font-size:15px;

}


.input-box input:focus{

    border-color:#2563eb;
    box-shadow:0 0 8px #2563eb55;

}



/* button */


.login-btn{

    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#2563eb;
    color:white;
    font-size:18px;
    cursor:pointer;
    transition:.3s;

}


.login-btn:hover{

    background:#1d4ed8;
    transform:translateY(-2px);

}


.back{

    text-align:center;
    margin-top:25px;

}


.back a{

    color:#2563eb;
    text-decoration:none;

}


.error{

color:red;
margin-bottom:10px;

}



</style>


</head>


<body>


<div class="login-container">


<!-- left -->

<div class="left">


<div class="icon">
🔐
</div>


<h1>Admin Panel</h1>


<p>
Manage users, staff, students and system settings from your dashboard.
</p>


</div>





<!-- right -->


<div class="right">


<h2>Admin Login</h2>

<p class="subtitle">
Welcome back! Please login to continue.
</p>



@if($errors->any())

<div class="error">

{{ $errors->first() }}

</div>

@endif




<form method="POST" action="/admin/login">

@csrf



<div class="input-box">

<label>Email</label>

<input 
type="email"
name="email"
placeholder="Enter admin email"
required>


</div>




<div class="input-box">

<label>Password</label>

<input 
type="password"
name="password"
placeholder="Enter password"
required>


</div>




<button class="login-btn">

Login

</button>



</form>



<div class="back">

<a href="{{route('home')}}">
← Back to Home
</a>

</div>



</div>


</div>



</body>

</html>