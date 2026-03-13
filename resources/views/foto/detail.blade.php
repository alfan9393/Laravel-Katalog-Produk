<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk - Katalog Produk</title>
    <style>
        body { font-family:'Segoe UI',Roboto,Arial; margin:0; padding:0; background: linear-gradient(135deg,#e0f2fe 0%,#bae6fd 100%); color:#333; }
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding:15px 0; box-shadow:0 2px 15px rgba(0,0,0,0.05); position: sticky; top:0; z-index: 1000; }
        .nav-content { width:90%; margin:auto; display:flex; justify-content:space-between; align-items:center; }
        .brand h2 { color:#0284c7; margin:0; font-size:24px; font-weight:800; text-transform: uppercase; }
        .container { width:80%; max-width:900px; margin:40px auto; background:white; padding:25px 30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
        .back { text-decoration:none; color:#0284c7; font-weight:600; display:inline-block; margin-bottom:15px; }
        img { width:100%; max-height:400px; object-fit:cover; border-radius:12px; margin-bottom:15px; }
        h2 { color:#0284c7; margin-top:0; }
        .harga { color:#2e7d32; font-weight:bold; font-size:18px; }
        .meta { font-size:14px; color:#666; margin-bottom:5px; }
        .actions { margin-bottom:15px; }
        .actions a { text-decoration:none; padding:8px 15px; border-radius:8px; margin-right:5px; color:white; font-weight:600; font-size:13px; }
        .edit-btn { background:#0284c7; }
        .delete-btn { background:#ef4444; }
        .chat-box { margin-top:30px; border:1px solid #ccc; border-radius:10px; max-height:300px; overflow-y:auto; padding:10px; background:#e5ddd5; }
        .chat-message { margin-bottom:10px; padding:8px 12px; border-radius:10px; max-width:70%; clear:both; word-wrap:break-word; }
        .chat-message.user { background:#dcf8c6; float:right; text-align:right; border-bottom-right-radius:0; }
        .chat-message.admin { background:#fff; float:left; text-align:left; border-bottom-left-radius:0; }
        .chat-user { font-size:12px; font-weight:600; margin-bottom:2px; }
        .chat-time { font-size:10px; color:#999; margin-left:5px; }
        .chat-form { margin-top:15px; display:flex; flex-direction:column; }
        .chat-form textarea { width:100%; padding:8px 10px; border-radius:8px; border:1px solid #ccc; resize:none; font-size:14px; min-height:50px; }
        .chat-form button { margin-top:10px; padding:10px 18px; border:none; border-radius:50px; background:#0284c7; color:white; font-weight:600; cursor:pointer; align-self:flex-end; }
        .chat-form button:hover { background:#0369a1; }
    
        .chat-box::after { content:""; display:block; clear:both; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="brand"><h2>KATALOG PRODUK</h2></div>
    </div>
</nav>

<div class="container">
    <a href="/foto" class="back">&larr; Kembali</a>

    @if(session('role') == 'admin')
    <div class="actions">
        <a href="/foto/edit/{{ $foto->id }}" class="edit-btn">Edit</a>
        <a href="/foto/delete/{{ $foto->id }}" class="delete-btn" onclick="return confirm('Yakin ingin menghapus produk ini?')">Delete</a>
    </div>
    @endif

    <img src="{{ asset('upload/'.$foto->file) }}" alt="{{ $foto->judul }}">
    <h2>{{ $foto->judul }}</h2>
    <p>{{ $foto->deskripsi }}</p>
    <p class="harga">Rp {{ number_format($foto->harga) }}</p>
    <p class="meta">Stok: {{ $foto->stok }}</p>
    <p class="meta">Expired: {{ $foto->expired }}</p>

    <h3>Chat dengan Admin</h3>

    <div class="chat-box">
        @foreach($chats as $c)
            <div class="chat-message {{ $c->role }}">
                <div class="chat-user">{{ $c->role == 'admin' ? 'Admin' : $c->name }}
                    <span class="chat-time">{{ \Carbon\Carbon::parse($c->created_at)->format('H:i') }}</span>
                </div>
                <div>{{ $c->isi }}</div>
            </div>
        @endforeach
    </div>

    <form action="/chat/send" method="POST" class="chat-form">
        @csrf
        <input type="hidden" name="foto_id" value="{{ $foto->id }}">
        <textarea name="isi" placeholder="Tulis pesan..." required></textarea>
        <button type="submit">Kirim</button>
    </form>
</div>

</body>
</html>