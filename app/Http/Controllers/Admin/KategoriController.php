<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function kategori()
    {
        $kategori = Category::all();
        return view('Admin.Kategori.index', compact('kategori'));
    }

    public function kategoriCreate(Request $request)
    {
        Category::create([
            'category' => $request->category,
            'slug' => Str::slug($request->category),
        ]);
        return redirect()->back()->with('Sukses', 'berhasil menambahkan data kategori');
    }

    public function kategoriUpdate(Request $request)
    {
        $kategori = Category::findOrFail($request->id);
        $kategori->category = $request->category;
        $kategori->slug = Str::slug($request->category);
        $kategori->update();
        return redirect()->back()->with('Sukses', 'berhasil mengubah data kategori');
    }

    public function kategoriHapus(Request $request)
    {
        $kategori = Category::findOrFail($request->id);
        $kategori->delete();
        return redirect()->back()->with('Delete', 'berhasil menghapus data kategori');
    }
}