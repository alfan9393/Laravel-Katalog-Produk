<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Katalog Produk</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top right, #e0f2fe, #f0f9ff);
            color: #1e293b;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 18px 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-content {
            width: 90%;
            max-width: 1100px;
            margin: auto;
        }

        .brand h2 {
            color: #0284c7;
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 26px;
            text-align: center;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        input[type=text],
        input[type=number],
        input[type=date],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-size: 15px;
            background: #f8fafc;
            transition: all 0.2s ease;
            outline: none;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            border-color: #0284c7;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.1);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }
        .image-preview {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px;
            background: #f1f5f9;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .image-preview img {
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .image-info {
            font-size: 13px;
            color: #64748b;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        input[type=file] {
            font-size: 14px;
            color: #64748b;
        }

        .btn-update {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            border: none;
            border-radius: 12px;
            background: #0284c7;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.3);
        }

        .btn-update:hover {
            background: #0369a1;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(2, 132, 199, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover { color: #0284c7; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="brand"><h2>KATALOG PRODUK</h2></div>
    </div>
</nav>

<div class="container">
    <h2>Edit Produk</h2>

    <form method="POST" action="/foto/update/{{$foto->id}}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="judul" value="{{$foto->judul}}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{$foto->deskripsi}}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="{{$foto->harga}}" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{$foto->stok}}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Tanggal Kadaluarsa</label>
            <input type="date" name="expired" value="{{$foto->expired}}">
        </div>

        <div class="form-group">
            <label>Gambar Sekarang</label>
            <div class="image-preview">
                <img src="{{ asset('upload/'.$foto->file) }}" width="100" height="100">
                <div class="image-info">
                    Gambar ini akan tetap digunakan kecuali Anda memilih file baru di bawah.
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="file">
        </div>

        <button type="submit" class="btn-update">Simpan Perubahan</button>
    </form>

    <a href="/foto" class="back-link">Batal dan Kembali</a>
</div>

</body>
</html>