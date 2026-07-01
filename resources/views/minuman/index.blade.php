<!DOCTYPE html>
<html>

<head>

<title>Data Minuman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<style>


body{
margin:0;
background:#f7f9fb;
font-family:'Segoe UI',sans-serif;
}



/* SIDEBAR */

.sidebar{

position:fixed;
left:0;
top:0;

width:270px;
height:100vh;

background:linear-gradient(180deg,#11998e,#7bcf52);

padding:30px 18px;

color:white;

}



.logo{

font-size:28px;
font-weight:bold;

}



.menu{

margin-top:50px;

}



.menu a{

display:block;

padding:16px;

color:white;

text-decoration:none;

border-radius:18px;

margin-bottom:15px;

font-weight:600;

}



.menu a:hover,
.active{

background:rgba(0,0,0,.25);

}





/* MAIN */

.main{

margin-left:270px;

padding:30px;

}




.topbar{

height:70px;

background:white;

border-radius:25px;

display:flex;

justify-content:space-between;

align-items:center;

padding:20px;

}




.title{

margin-top:40px;

}



.title h1{

font-weight:700;

}





.btn-add{

background:#129447;

color:white;

border:none;

border-radius:15px;

padding:14px 25px;

}







.search{

background:white;

padding:15px;

border-radius:20px;

margin:30px 0;

box-shadow:0 5px 20px #ddd;

}







.card-drink{

background:white;

border-radius:25px;

overflow:hidden;

box-shadow:0 10px 25px #ddd;

transition:.3s;

}



.card-drink:hover{

transform:translateY(-8px);

}




.card-drink img{

width:100%;

height:220px;

object-fit:cover;

}



.card-body{

padding:20px;

}



.badge{

background:#dff8eb;

color:#119447;

padding:8px 15px;

border-radius:20px;

}



.price{

color:#119447;

font-size:22px;

font-weight:bold;

}




.btn-edit{

background:#ffc107;

border:none;

}



.btn-del{

background:#ef4444;

color:white;

border:none;

}



</style>


</head>



<body>




<div class="sidebar">


<div class="logo">

🥤 Drink Admin

</div>



<div class="menu">


<a href="/dashboard">

<i class="bi bi-house"></i>
Dashboard

</a>



<a class="active">

<i class="bi bi-cup-straw"></i>

Data Minuman

</a>



<a href="/minuman/create">

<i class="bi bi-plus-circle"></i>

Tambah Menu

</a>



<a href="/logout">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>



</div>


</div>






<div class="main">



<div class="topbar">


<div>

☰

</div>


<div>

👤 Admin

</div>


</div>







<div class="title d-flex justify-content-between align-items-center">


<div>

<h1>

🥤 Data Menu Minuman

</h1>

<p class="text-muted">

Kelola semua daftar menu minuman

</p>


</div>




<a href="/minuman/create"
class="btn-add">


+ Tambah Minuman

</a>



</div>






<div class="search">


<i class="bi bi-search"></i>

&nbsp;

Cari minuman...


</div>








<div class="row g-4">



@foreach($minuman as $item)


<div class="col-md-3">



<div class="card-drink">



@if($item->gambar)

<img src="{{asset('storage/'.$item->gambar)}}">

@else

<img src="https://via.placeholder.com/300">

@endif





<div class="card-body">



<span class="badge">

{{$item->jenis}}

</span>




<h4 class="mt-3">

{{$item->nama_minuman}}

</h4>




<div class="price">

Rp {{number_format($item->harga)}}

</div>




<p>

🥤 {{$item->ukuran}}

</p>





<div class="d-flex gap-2">


<a href="/minuman/{{$item->id}}/edit"

class="btn btn-edit w-50">

✏ Edit

</a>





<form action="/minuman/{{$item->id}}"

method="POST"

class="w-50">


@csrf

@method('DELETE')


<button class="btn btn-del w-100">

🗑

</button>


</form>



</div>




</div>



</div>


</div>




@endforeach





</div>





</div>




</body>

</html>