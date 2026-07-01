<!DOCTYPE html>
<html>

<head>

<title>Drink Admin</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">



<style>


*{
font-family:'Segoe UI',sans-serif;
}


body{

background:#f5faf7;
margin:0;

}





/* SIDEBAR */


.sidebar{

position:fixed;

width:260px;

height:100vh;

background:
linear-gradient(
180deg,
#087f5b,
#8bd95b
);


padding:25px;

color:white;

}



.logo{

font-size:26px;
font-weight:800;

}



.menu{

margin-top:45px;

}



.menu a{

display:flex;

gap:15px;

padding:15px;

margin-bottom:15px;

border-radius:18px;

color:white;

text-decoration:none;

font-weight:600;

transition:.3s;

}



.menu a:hover,
.active{

background:#ffffff33;

transform:translateX(5px);

}





.profile{

position:absolute;

bottom:30px;

background:#ffffff33;

padding:15px;

border-radius:20px;

width:210px;

}








/* MAIN */


.main{

margin-left:260px;

padding:30px;

}





.top{

background:white;

height:70px;

border-radius:22px;

display:flex;

justify-content:space-between;

align-items:center;

padding:20px;

box-shadow:0 10px 25px #ddd;

}





/* HERO */


.hero{

margin-top:30px;

height:260px;

border-radius:35px;

padding:45px;

color:white;

position:relative;

overflow:hidden;

display:flex;

align-items:center;

justify-content:space-between;


background:

linear-gradient(
120deg,
#087f5b,
#62d96b
);


box-shadow:
0 20px 40px rgba(0,0,0,.15);

}




.hero h1{

font-size:55px;

font-weight:800;

}


.hero p{

font-size:18px;

}





.hero img{


position:absolute;

right:-10px;

bottom:-40px;


width:390px;


filter:
drop-shadow(
0 25px 20px rgba(0,0,0,.25)
);



animation:float 3s infinite ease-in-out;


}




@keyframes float{


50%{

transform:translateY(-15px);

}

}





.hero::after{


content:"";

position:absolute;

right:-80px;

top:-80px;

width:260px;

height:260px;

background:#ffffff22;

border-radius:50%;

}








/* CARD */


.box{

background:white;

border-radius:28px;

padding:25px;

box-shadow:

0 15px 35px #e5e5e5;

height:100%;

transition:.3s;

}



.box:hover{

transform:translateY(-8px);

}





.icon{

width:65px;

height:65px;

border-radius:20px;

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

background:#e8fff4;

}





.number{

font-size:40px;

font-weight:bold;

color:#087f5b;

}





.btn{

border-radius:20px;

}





.quick{

margin-top:30px;

background:white;

padding:30px;

border-radius:25px;

box-shadow:0 10px 30px #ddd;

}



</style>



</head>



<body>




<!-- SIDEBAR -->


<div class="sidebar">



<div class="logo">

🥤 Drink Admin

</div>




<div class="menu">



<a class="active">

<i class="bi bi-house"></i>

Dashboard

</a>



<a href="/minuman">

<i class="bi bi-cup-straw"></i>

Data Minuman

</a>




<a href="/minuman/create">

<i class="bi bi-plus-circle"></i>

Tambah Menu

</a>




<a href="/export-pdf">

<i class="bi bi-file-earmark-pdf"></i>

Laporan

</a>




<a href="/logout">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>



</div>






<div class="profile">

👤 Admin

<br>

<small>

Administrator

</small>


</div>



</div>







<!-- CONTENT -->


<div class="main">





<div class="top">


<h5>
Dashboard
</h5>


<div>

🔔 &nbsp; 👤 Admin

</div>


</div>









<!-- HERO -->


<div class="hero">



<div>


<h1>

Halo Admin 👋

</h1>


<p>

Selamat datang di sistem pengelolaan menu minuman.

</p>



<a href="/minuman/create"

class="btn btn-light px-4">


+ Tambah Minuman


</a>


</div>





<img src="{{ asset('images/drink.png') }}">



</div>









<span class="d-block mt-3">

📅 30 Juni 2026

&nbsp;

⏰ {{date('H:i')}}

&nbsp;

⚙ Admin Panel

</span>









<!-- CARD -->


<div class="row mt-4 g-4">






<div class="col-md-4">


<div class="box">


<div class="icon">

🥤

</div>


<h5 class="mt-3">

Total Minuman

</h5>



<div class="number">

{{\App\Models\Minuman::count()}}

</div>



</div>


</div>









<div class="col-md-4">


<div class="box">


<div class="icon">

📄

</div>


<h5>

Laporan

</h5>


<p>

Cetak data minuman PDF

</p>



<a href="/export-pdf"

class="btn btn-success w-100">

Export PDF

</a>



</div>


</div>









<div class="col-md-4">


<div class="box">


<div class="icon">

➕

</div>


<h5>

Tambah Menu

</h5>



<p>

Tambahkan minuman baru

</p>



<a href="/minuman/create"

class="btn btn-warning w-100">

Tambah Sekarang

</a>



</div>


</div>





</div>









<div class="quick">


<h4>

✨ Quick Information

</h4>


<hr>



<div class="row">



<div class="col">

🥤

<b>Tema</b>

<br>

<small>

Manajemen Menu Minuman

</small>


</div>




<div class="col">

📦

<b>Fitur</b>

<br>

<small>

CRUD + Upload Gambar

</small>


</div>




<div class="col">

🔒

<b>Keamanan</b>

<br>

<small>

Admin Login System

</small>


</div>




</div>


</div>







</div>





</body>


</html>