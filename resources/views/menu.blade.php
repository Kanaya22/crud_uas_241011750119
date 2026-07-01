<!DOCTYPE html>
<html>

<head>

<title>Menu Minuman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f8f6;
}


.card{
border:none;
border-radius:20px;
overflow:hidden;
box-shadow:0 10px 25px #ddd;
}


.card img{
height:220px;
object-fit:cover;
}


</style>

</head>


<body>


<div class="container mt-5">


<h1 class="fw-bold text-success mb-4">
🥤 Semua Menu Minuman
</h1>


<div class="row">


@foreach($minuman as $m)


<div class="col-md-4 mb-4">


<div class="card">


<img src="{{ asset('storage/'.$m->gambar) }}">


<div class="card-body">


<span class="badge bg-success">
{{ $m->jenis }}
</span>


<h4 class="mt-3">
{{ $m->nama_minuman }}
</h4>


<h5 class="text-success">
Rp {{ number_format($m->harga) }}
</h5>


<p>
Ukuran : {{ $m->ukuran }}
</p>


</div>


</div>


</div>


@endforeach


</div>


</div>


</body>

</html>