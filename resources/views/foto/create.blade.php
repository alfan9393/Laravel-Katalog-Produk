<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Foto - Katalog Produk</title>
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
            display: flex;
            flex-direction: column;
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

        .form-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .form-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .form-container h2 {
            color: #0f172a;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }

        .form-container input[type=text],
        .form-container input[type=number],
        .form-container input[type=date],
        .form-container textarea {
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

        .form-container textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-container input[type=file] {
            width: 100%;
            padding: 10px;
            background: #f1f5f9;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
            cursor: pointer;
        }

        .form-container input:focus,
        .form-container textarea:focus {
            border-color: #0284c7;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.1);
        }

        .btn-submit {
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

        .btn-submit:hover {
            background: #0369a1;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(2, 132, 199, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #0284c7;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="brand"><h2>KATALOG PRODUK</h2></div>
    </div>
</nav>

<div class="form-wrapper">
    <div class="form-container">
        <h2>Tambah Produk Baru</h2>

        <form method="POST" action="/foto/store" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Judul Produk</label>
                <input type="text" name="judul" placeholder="Masukkan judul foto/produk" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" placeholder="Ceritakan detail produk ini..."></textarea>
            </div>

            <div class="form-group">
                <label>File Foto</label>
                <input type="file" name="file" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" placeholder="Contoh: 50000" required>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="Jumlah stok" required>
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="expired">
            </div>

            <button type="submit" class="btn-submit">Simpan Produk</button>
        </form>

        <a href="/foto" class="back-link">Batal dan Kembali</a>
    </div>
</div>

</body>
</html>