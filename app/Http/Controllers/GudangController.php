<?php

namespace App\Http\Controllers;
use App\Models\Barang;

use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if($request->keyword){
            $query->where('id_barang','like','%'.$request->keyword.'%')
                  ->orWhere('nama_barang','like','%'.$request->keyword.'%');
        }

        $barang = $query->get();

        return view('gudang.index', compact('barang'));
    }
}
