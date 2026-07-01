<!DOCTYPE html>
<html>

<head>

<title>Drink Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

*{
font-family:'Segoe UI',sans-serif;
}


body{

background:#f7fbf8;
margin:0;

}


/* NAVBAR */

.navbar{

height:85px;

background:white;

box-shadow:0 8px 25px #ddd;

}


.logo{

font-size:27px;
font-weight:800;
color:#087443;

}


.menu{

display:flex;
gap:35px;

}



.menu a{

text-decoration:none;
color:#444;
font-weight:600;
transition:.3s;

}



.menu a:hover{

color:#087443;

}



.active{

color:#087443!important;

}




.login-btn{

border-radius:30px;
padding:12px 28px;

}





/* HERO */


.hero{

margin-top:35px;

height:430px;

border-radius:35px;

padding:60px;

background:

linear-gradient(
120deg,
#006b45,
#65df72
);


color:white;

display:flex;

align-items:center;

justify-content:space-between;

overflow:hidden;

position:relative;

box-shadow:
0 20px 50px #bdebd0;


}



.hero h1{

font-size:75px;

font-weight:900;

line-height:1;

}



.hero h1 span{

color:#d9ff70;

}



.hero p{

font-size:20px;

max-width:500px;

}



.hero img{


width:520px;

position:absolute;

right:-20px;

bottom:-40px;


filter:
drop-shadow(
0 30px 25px #0005
);


animation:float 3s infinite;


}




@keyframes float{


50%{

transform:translateY(-15px);

}


}





.welcome{

background:#ffffff33;

padding:10px 20px;

border-radius:30px;

display:inline-block;

}



.btn-menu{


background:white;

color:#087443;

padding:15px 35px;

border-radius:30px;

font-weight:bold;

text-decoration:none;


display:inline-block;

margin-top:20px;

transition:.3s;

}



.btn-menu:hover{

transform:translateY(-5px);

}



/* TITLE */


.menu-title{

margin-top:60px;

font-weight:800;

}





/* CARD */


.card{

border:none;

border-radius:25px;

overflow:hidden;

box-shadow:
0 15px 35px #ddd;

transition:.3s;

}


.card:hover{

transform:translateY(-10px);

}



.card img{

height:230px;

object-fit:cover;

}




.price{

font-size:22px;

font-weight:bold;

color:#087443;

}




.badge{

background:#087443;

}




/* BENEFIT */


.benefit{

margin-top:50px;

background:white;

padding:30px;

border-radius:30px;

box-shadow:0 15px 35px #ddd;

}





footer{

margin-top:60px;

background:#004d38;

padding:25px;

color:white;

}




</style>


</head>




<body>




<nav class="navbar">


<div class="container">


<div class="logo">

🥤 Drink Store

</div>




<div class="menu">


<a href="/" class="active">

Beranda

</a>


<a href="/menu">

Menu

</a>



<a href="/about">

Tentang Kami

</a>



<a href="/contact">

Kontak

</a>


</div>




<a href="/login"

class="btn btn-outline-success login-btn">

Login Admin

</a>



</div>


</nav>









<div class="container">





<!-- HERO -->


<div class="hero">



<div>


<div class="welcome">

Selamat Datang 👋

</div>



<h1>

Drink

<span>

Store

</span>


</h1>




<p>

Nikmati berbagai minuman segar dengan kualitas terbaik.
Pilihan favorit untuk menemani harimu.

</p>




<a href="/menu"

class="btn-menu">

Lihat Menu →

</a>



</div>




<img src="{{ asset('storage/images/drink.png') }}">

</div>








<h2 class="menu-title">

🥤 Menu Populer

</h2>



<p>

Pilihan minuman favorit pelanggan kami

</p>







<div class="row g-4">



@foreach($minuman as $m)


<div class="col-md-3">


<div class="card">



<img src="{{asset('storage/'.$m->gambar)}}">



<div class="card-body">



<span class="badge rounded-pill">

{{$m->jenis}}

</span>



<h4 class="mt-3">

{{$m->nama_minuman}}

</h4>




<p>

Minuman segar pilihan terbaik

</p>



<div class="price">

Rp {{number_format($m->harga)}}

</div>



<small>

🥤 Ukuran {{$m->ukuran}}

</small>




</div>



</div>


</div>



@endforeach




</div>








<div class="benefit row text-center">



<div class="col">

<h2>🥤</h2>

<b>Banyak Pilihan</b>

<p>
Beragam menu minuman
</p>

</div>



<div class="col">

<h2>🛡️</h2>

<b>Aman & Higienis</b>

<p>
Kualitas terbaik
</p>

</div>




<div class="col">

<h2>🚚</h2>

<b>Cepat & Praktis</b>

<p>
Mudah digunakan
</p>

</div>



</div>







</div>







<footer>


<div class="text-center">

© 2026 Drink Store | All Rights Reserved

</div>


</footer>





</body>


</html>