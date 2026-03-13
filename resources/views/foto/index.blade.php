<!DOCTYPE html>
<html>
<head>
    <title>Katalog Produk</title>
    <style>
        body {
            font-family:'Segoe UI',Roboto,Arial;
            background:linear-gradient(135deg,#e0f2fe 0%,#bae6fd 100%);
            margin:0;
            color:#333;
        }
        .navbar {
            background:rgba(255,255,255,0.95);
            backdrop-filter:blur(10px);
            padding:15px 0;
            box-shadow:0 2px 15px rgba(0,0,0,0.05);
            position:sticky;
            top:0;
            z-index:1000;
        }
        .nav-content {
            width:90%;
            margin:auto;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .brand h2 {
            color:#0284c7;
            margin:0;
            font-size:24px;
            font-weight:800;
            text-transform:uppercase;
        }
        .hero-banner {
            text-align:center;
            padding:35px 20px;
            background:#f0f9ff;
            margin:20px auto 40px auto;
            width:85%;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(2,132,199,0.1);
            border:1px solid #e0f2fe;
        }
        .welcome-msg {
            margin:0;
            font-size:17px;
            color:#0369a1;
            max-width:800px;
            margin:auto;
            line-height:1.6;
        }
        .nav-actions {
            display:flex;
            align-items:center;
            gap:15px;
        }
        .logout {
            background:#ef4444;
            color:white;
            padding:8px 18px;
            border-radius:50px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
        }
        .addbtn {
            background:#0284c7;
            color:white;
            padding:8px 20px;
            border-radius:50px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
        }
        .container {
            width:90%;
            margin:auto;
            padding-bottom:50px;
        }
        .grid {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:25px;
        }
        .card {
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 3px 12px rgba(0,0,0,0.1);
            transition:0.2s;
            position:relative;
        }
        .card:hover {
            transform:translateY(-5px);
        }
        .card img {
            width:100%;
            height:230px;
            object-fit:cover;
        }
        .card-body {
            padding:12px;
        }
        .harga {
            color:#2e7d32;
            font-weight:bold;
            font-size:16px;
        }
        .meta {
            font-size:13px;
            color:#666;
        }
        .detail-btn {
            background:#0284c7;
            color:white;
            padding:8px 15px;
            border-radius:8px;
            text-decoration:none;
            font-weight:600;
            display:inline-block;
            margin-top:8px;
        }
        .actions {
            position:absolute;
            top:10px;
            right:10px;
            display:flex;
            gap:5px;
        }
        .actions a {
            padding:5px 10px;
            border-radius:6px;
            font-size:12px;
            font-weight:600;
            color:white;
            text-decoration:none;
        }
        .edit-btn { background:#f59e0b; }
        .delete-btn { background:#ef4444; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="brand"><h2>KATALOG PRODUK</h2></div>
        <div class="nav-actions">
            @if(session('role') == 'admin')
            <a class="addbtn" href="/foto/create">+ Produk</a>
            @endif
            <a class="logout" href="/logout">Logout</a>
        </div>
    </div>
</nav>

<div class="hero-banner">
    <p class="welcome-msg">
        Selamat berbelanja <b>{{ session('name') }}</b>! Temukan produk berkualitas dengan penawaran spesial hanya untuk Anda. 
    </p>
</div>

<div class="container">
    <div class="grid">
        @foreach($foto as $f)
        <div class="card">
            @if(session('role') == 'admin')
            <div class="actions">
                <a href="/foto/edit/{{ $f->id }}" class="edit-btn">Edit</a>
                <a href="/foto/delete/{{ $f->id }}" class="delete-btn"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">Delete</a>
            </div>
            @endif
            <img src="{{ asset('upload/'.$f->file) }}" alt="{{ $f->judul }}">
            <div class="card-body">
                <h3>{{ $f->judul }}</h3>
                <p>{{ $f->deskripsi }}</p>
                <p class="harga">Rp {{ number_format($f->harga) }}</p>
                <p class="meta">Stok: {{ $f->stok }}</p>
                <p class="meta">Expired: {{ $f->expired }}</p>
                <a class="detail-btn" href="/foto/{{ $f->id }}">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>