<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<style>

*{
    box-sizing:border-box;
}


body{

    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(
        135deg,
        #0f9b63,
        #8eea9b
    );

    font-family:'Segoe UI',sans-serif;

}


/* kotak login */

.login-card{

    width:380px;
    padding:45px;

    background:white;

    border-radius:30px;

    box-shadow:
    0 20px 50px rgba(0,0,0,.2);

    text-align:center;

}



.logo{

    font-size:60px;
    margin-bottom:10px;

}


h2{

    color:#087f3d;
    font-size:30px;
    margin-bottom:5px;

}



p{

    color:#777;

}



/* input */

.form-control{

    width:100%;
    padding:15px;

    margin-top:15px;

    border-radius:15px;

    border:1px solid #ddd;

}



.form-control:focus{

    outline:none;
    border-color:#0f9b63;

}



/* tombol */

.btn-login{

    margin-top:25px;

    width:100%;

    padding:15px;

    border:none;

    border-radius:20px;

    background:#0f9b63;

    color:white;

    font-size:16px;

    font-weight:bold;

    cursor:pointer;

}



.btn-login:hover{

    background:#087f3d;

}


.footer{

    margin-top:20px;

    font-size:13px;
    color:#888;

}


</style>


</head>



<body>



<div class="login-card">


<div class="logo">
🥤
</div>


<h2>
Drink Admin
</h2>


<p>
Masuk untuk mengelola menu minuman
</p>



<form method="POST" action="{{ route('login') }}">

@csrf


<input 
class="form-control"
type="email"
name="email"
placeholder="Email Admin">



<input 
class="form-control"
type="password"
name="password"
placeholder="Password">



<button class="btn-login">

Login Admin

</button>


</form>



<div class="footer">

© 2026 Drink Store

</div>


</div>