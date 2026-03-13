<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FotoController extends Controller
{
    public function index()
    {
        $foto = DB::table('foto_produk')
            ->join('users', 'users.id', '=', 'foto_produk.user_id')
            ->select('foto_produk.*', 'users.name')
            ->get();

        return view('foto.index', compact('foto'));
    }

    public function create()
    {
        return view('foto.create');
    }

    public function store(Request $request)
    {
        $file = $request->file('file');
        $nama_file = $file ? time() . "." . $file->getClientOriginalExtension() : null;

        if ($file) {
            $file->move(public_path('upload'), $nama_file);
        }

        DB::table('foto_produk')->insert([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'expired' => $request->expired,
            'file' => $nama_file,
            'user_id' => session('user_id')
        ]);

        return redirect('/foto');
    }

    public function edit($id)
    {
        $foto = DB::table('foto_produk')->where('id', $id)->first();
        return view('foto.edit', compact('foto'));
    }

    public function update(Request $request, $id)
    {
        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'expired' => $request->expired
        ];

        if ($request->file('file')) {
            $file = $request->file('file');
            $nama_file = time() . "." . $file->getClientOriginalExtension();
            $file->move(public_path('upload'), $nama_file);
            $data['file'] = $nama_file;
        }

        DB::table('foto_produk')->where('id', $id)->update($data);
        return redirect('/foto');
    }

    public function delete($id)
    {
        DB::table('foto_produk')->where('id', $id)->delete();
        return redirect('/foto');
    }
    public function detail($id)
    {
        $foto = DB::table('foto_produk')->where('id', $id)->first();

        $chats = DB::table('chat')
            ->where('foto_id', $id)
            ->join('users', 'users.id', '=', 'chat.user_id')
            ->select('chat.*', 'users.name')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('foto.detail', compact('foto', 'chats'));
    }
}