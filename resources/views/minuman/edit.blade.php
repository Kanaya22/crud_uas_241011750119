<!DOCTYPE html>

<html>

<head>

<title>Edit Minuman</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>



<body>


<div class="container mt-5">


<h2>
Edit Minuman
</h2>



<form action="/minuman/{{$minuman->id}}"
method="POST"
enctype="multipart/form-data">


@csrf

@method('PUT')



<label>Nama Minuman</label>

<input 
type="text"
name="nama_minuman"
value="{{$minuman->nama_minuman}}"
class="form-control mb-3">




<label>Jenis</label>

<input 
type="text"
name="jenis"
value="{{$minuman->jenis}}"
class="form-control mb-3">




<label>Harga</label>

<input 
type="number"
name="harga"
value="{{$minuman->harga}}"
class="form-control mb-3">




<label>Ukuran</label>

<input 
type="text"
name="ukuran"
value="{{$minuman->ukuran}}"
class="form-control mb-3">




<label>Ganti Gambar</label>

<input 
type="file"
name="gambar"
class="form-control mb-3">



<button class="btn btn-warning">

Update

</button>



</form>


</div>


</body>


</html>