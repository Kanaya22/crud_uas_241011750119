<!DOCTYPE html>

<html>

<head>

<title>Laporan Minuman</title>


<style>

body{
font-family:Arial;
}


h2{

text-align:center;

}


table{

width:100%;
border-collapse:collapse;

}


td,th{

border:1px solid black;
padding:10px;

}


</style>


</head>



<body>


<h2>
🥤 Laporan Data Minuman
</h2>



<table>


<tr>

<th>No</th>
<th>Nama</th>
<th>Jenis</th>
<th>Harga</th>
<th>Ukuran</th>

</tr>



@foreach($data as $d)

<tr>

<td>
{{$loop->iteration}}
</td>


<td>
{{$d->nama_minuman}}
</td>


<td>
{{$d->jenis}}
</td>


<td>
Rp {{number_format($d->harga)}}
</td>


<td>
{{$d->ukuran}}
</td>


</tr>


@endforeach



</table>


</body>

</html>