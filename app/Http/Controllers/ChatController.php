<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'foto_id'=>'required',
            'isi'=>'required'
        ]);
DB::table('chat')->insert([
    'foto_id' => $request->foto_id,
    'user_id' => session('user_id'), 
    'name' => session('name'),
    'role' => session('role'),
    'isi' => $request->isi,
    'created_at' => now(),
    'updated_at' => now()
]);

        return back();
    }
}