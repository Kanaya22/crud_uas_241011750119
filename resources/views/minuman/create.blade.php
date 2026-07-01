<!DOCTYPE html>
<html>

<head>
<title>Tambah Minuman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


<style>

body{
background:#f7f9fc;
font-family:'Segoe UI',sans-serif;
}


/* SIDEBAR */

.sidebar{
position:fixed;
width:260px;
height:100vh;
background:linear-gradient(#10a67a,#8bd957);
color:white;
padding:25px;
}


.logo{
font-size:26px;
font-weight:bold;
}


.menu{
margin-top:50px;
}


.menu a{
display:block;
padding:16px;
margin:12px 0;
border-radius:18px;
color:white;
text-decoration:none;
font-weight:600;
}


.menu a:hover,
.active{
background:#126149;
}



.profile{

position:absolute;
bottom:30px;
background:#ffffff40;
padding:15px;
border-radius:20px;
width:210px;

}




.main{
margin-left:260px;
padding:35px;
}





.topbar{

height:70px;
background:white;
border-radius:20px;
display:flex;
justify-content:space-between;
align-items:center;
padding:20px;

}





.hero{

margin-top:25px;
height:170px;
border-radius:30px;
background:linear-gradient(100deg,#10a67a,#7bdc70);

color:white;
padding:35px;

}



.hero h1{
font-size:38px;
}



.card-box{

background:white;
border-radius:28px;
padding:30px;
box-shadow:0 15px 35px #ddd;

}




.form-control,
.form-select{

height:50px;
border-radius:15px;

}




textarea{

border-radius:15px!important;

}




.upload{

height:230px;
border:2px dashed #8b7cff;
border-radius:20px;

display:flex;
align-items:center;
justify-content:center;
text-align:center;

background:#faf9ff;

}



.preview{

height:230px;

border-radius:20px;

background:#f2f2ff;

display:flex;
align-items:center;
justify-content:center;

font-size:100px;

}





.btn-save{

background:#16a06f;
color:white;

border-radius:15px;
padding:15px 35px;

font-weight:bold;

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
🏠 Dashboard
</a>


<a href="/minuman">
🥤 Data Minuman
</a>


<a class="active">
➕ Tambah Menu
</a>


<a>
📄 Laporan
</a>


<a href="/logout">
↪ Logout
</a>


</div>



<div class="profile">

👤 Admin

<br>

<small>Administrator</small>

</div>


</div>







<div class="main">



<div class="topbar">


☰


<div>

🔔 &nbsp; 👤 Admin

</div>


</div>






<div class="hero">


<h1>
Tambah Minuman ✨
</h1>


<p>
Tambahkan menu minuman baru ke dalam sistem
</p>


</div>








<form action="/minuman" method="POST" enctype="multipart/form-data">

@csrf



<div class="row mt-4 g-4">





<div class="col-md-7">


<div class="card-box">



<h3>
🥤 Informasi Minuman
</h3>


<hr>



<label>
Nama Minuman
</label>

<input 
class="form-control mb-3"
name="nama_minuman"
placeholder="Masukkan nama minuman">





<div class="row">


<div class="col">


<label>
Jenis
</label>


<select class="form-select mb-3"
name="jenis">


<option>Tea</option>
<option>Coffee</option>
<option>Juice</option>
<option>Milk</option>


</select>


</div>





<div class="col">


<label>
Harga
</label>


<input
class="form-control mb-3"
name="harga"
placeholder="Masukkan harga">


</div>


</div>






<label>
Ukuran
</label>


<select
class="form-select mb-3"
name="ukuran">


<option>Small</option>
<option>Medium</option>
<option>Large</option>


</select>






<label>
Deskripsi
</label>


<textarea
class="form-control mb-3"
rows="4"
placeholder="Deskripsi minuman"></textarea>






<button class="btn btn-secondary">

← Batal

</button>



<button class="btn btn-save">

💾 Simpan Minuman

</button>



</div>



</div>









<div class="col-md-5">


<div class="card-box">


<h3>
🖼 Gambar Minuman
</h3>


<p>
Upload gambar minuman yang menarik
</p>



<div class="upload">


<div>

<i class="bi bi-cloud-upload fs-1"></i>


<br>


Klik untuk upload gambar

<br>

PNG JPG JPEG


<input 
type="file"
class="form-control mt-3"
name="gambar">


</div>



</div>





<div class="mt-4">


<h5>
Preview Gambar
</h5>


<div class="preview">

🥤


</div>


</div>




</div>


</div>







</div>



</form>





</div>



</body>

</html>