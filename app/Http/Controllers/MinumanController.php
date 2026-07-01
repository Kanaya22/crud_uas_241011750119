<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use Illuminate\Http\Request;


class MinumanController extends Controller
{


    // tampil semua data
    public function index()
    {

        $minuman = Minuman::all();

        return view('minuman.index', compact('minuman'));

    }



    // halaman tambah
    public function create()
    {

        return view('minuman.create');

    }





    // simpan data
    public function store(Request $request)
    {


        $request->validate([

            'gambar'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'nama_minuman'=>'required',

            'jenis'=>'required',

            'harga'=>'required',

            'ukuran'=>'required'

        ]);



        $gambar = null;



        if($request->hasFile('gambar'))
        {

            $gambar = $request
            ->file('gambar')
            ->store('minuman','public');

        }



        Minuman::create([


            'gambar'=>$gambar,

            'nama_minuman'=>$request->nama_minuman,

            'jenis'=>$request->jenis,

            'harga'=>$request->harga,

            'ukuran'=>$request->ukuran


        ]);




        return redirect('/minuman')
        ->with('success','Data berhasil ditambahkan');


    }





    // halaman edit
    public function edit(string $id)
    {


        $minuman = Minuman::findOrFail($id);


        return view('minuman.edit',
        compact('minuman'));


    }





    // update data
    public function update(Request $request,string $id)
    {


        $minuman = Minuman::findOrFail($id);



        $request->validate([

            'nama_minuman'=>'required',

            'jenis'=>'required',

            'harga'=>'required',

            'ukuran'=>'required'

        ]);




        $minuman->update([


            'nama_minuman'=>$request->nama_minuman,

            'jenis'=>$request->jenis,

            'harga'=>$request->harga,

            'ukuran'=>$request->ukuran


        ]);




        return redirect('/minuman');

    }






    // hapus
    public function destroy(string $id)
    {


        $minuman = Minuman::findOrFail($id);


        $minuman->delete();


        return redirect('/minuman');


    }



}