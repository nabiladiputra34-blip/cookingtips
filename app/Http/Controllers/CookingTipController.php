<?php

namespace App\Http\Controllers;

use App\Models\CookingTip;
use Illuminate\Http\Request;

class CookingTipController extends Controller
{
    public function index()
    {
        $tips = CookingTip::latest()->paginate(9);
        return view('tips.index', compact('tips'));
    }

    public function create()
    {
        return view('tips.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tips'  => 'required',
            'gambar'=> 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('tips', 'public');
        }

        CookingTip::create([
            'judul' => $request->judul,
            'tips'  => $request->tips,
            'gambar'=> $path
        ]);

        return redirect('/tips')->with('success','Tips berhasil ditambahkan');
    }
}
