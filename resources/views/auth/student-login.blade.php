<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login</title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }


        body {

            height: 100vh;

            background: linear-gradient(135deg,
                    #e0f2fe,
                    #f8fafc);

            display: flex;
            justify-content: center;
            align-items: center;

        }



        .container {

            width: 900px;
            height: 520px;

            background: white;

            border-radius: 25px;

            overflow: hidden;

            display: flex;

            box-shadow:
                0 20px 50px rgba(14, 165, 233, .18);

        }





        .left {

            width: 50%;

            background: linear-gradient(135deg,
                    #38bdf8,
                    #0284c7);

            color: white;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            padding: 40px;

        }




        .icon {

            font-size: 90px;

            filter: drop-shadow(0 5px 10px #0003);

        }




        .left h1 {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .left p {
            text-align: center;
            line-height: 1.6;
            opacity: .9;
        }




        .right{

width:50%;

padding:45px 55px;

display:flex;

flex-direction:column;

justify-content:center;

}



.right h2{

font-size:32px;

color:#0f172a;

margin-bottom:8px;

}



.subtitle{

color:#64748b;

margin-bottom:25px;

}



.input-box{

margin-bottom:18px;

}



.input-box label{

display:block;

font-size:15px;

font-weight:600;

color:#334155;

margin-bottom:7px;

}



.input-box input{

width:100%;

height:45px;

padding:12px 15px;

border-radius:10px;

border:1px solid #bae6fd;

outline:none;

background:#f8fafc;

font-size:15px;

}



.input-box input:focus{

border-color:#0ea5e9;

box-shadow:0 0 8px #0ea5e955;

}




button{

height:45px;

width:100%;

border:none;

border-radius:10px;

background:#0ea5e9;

color:white;

font-size:17px;

font-weight:600;

cursor:pointer;

margin-top:5px;

}



button:hover{

background:#0284c7;

}



.back{

margin-top:22px;

text-align:center;

}



.back a{

color:#0284c7;

font-size:15px;

text-decoration:none;

}

        .error {

            color: red;
            margin-bottom: 10px;

        }
    </style>


</head>


<body>



    <div class="container">



        <div class="left">


            <div class="icon">
                🎓
            </div>


            <h1>
                Student Portal
            </h1>


            <p>

                Access courses, assignments,
                attendance and learning materials.

            </p>


        </div>





        <div class="right">


            <h2>
                Student Login
            </h2>


            <p class="subtitle">
                Welcome back student
            </p>




            @if($errors->any())

            <div class="error">

                {{ $errors->first() }}

            </div>

            @endif





            <form method="POST" action="/student/login">

                @csrf


                <div class="input-box">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email"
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



                <button>
                    Login
                </button>


            </form>




            <div class="back">


                <a href="{{route('student.register')}}">
                    Create new account
                </a>

                <br><br>


                <a href="{{route('home')}}">
                    ← Back Home
                </a>


            </div>



        </div>


    </div>



</body>

</html>