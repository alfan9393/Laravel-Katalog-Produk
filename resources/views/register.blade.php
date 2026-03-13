<!DOCTYPE html>
<html>
<head>
    <title>Register - Katalog Produk</title>
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: radial-gradient(circle at top right, #e0f2fe, #f0f9ff);
        color: #1e293b;
        display: flex;
        flex-direction: column;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .brand h2 {
        color: #0284c7;
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .register-container {
        width: 100%;
        max-width: 420px;
        margin: auto; 
        background: white;
        padding: 40px 32px;
        border-radius: 20px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        text-align: center;
    }

    .register-container h2 {
        color: #0f172a;
        margin-bottom: 25px;
        font-size: 32px;
        font-weight: 700;
    }

    .register-container form input[type=text],
    .register-container form input[type=email],
    .register-container form input[type=password] {
        width: 100%;
        padding: 14px 16px;
        margin: 8px 0 12px 0;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        font-size: 15px;
        background: #f8fafc;
        transition: all 0.2s ease;
        outline: none;
    }

    .register-container form input:focus {
        border-color: #0284c7;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.1);
    }

    .register-container form button {
        width: 100%;
        padding: 14px;
        margin-top: 15px;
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

    .register-container form button:hover {
        background: #0369a1;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(2, 132, 199, 0.4);
    }

    .register-container form button:active {
        transform: translateY(0);
    }

    .register-container .login-link {
        margin-top: 25px;
        display: block;
        font-size: 14px;
        color: #64748b;
        text-decoration: none;
        transition: color 0.2s;
    }

    .register-container .login-link:hover {
        color: #0284c7;
        text-decoration: underline;
    }
</style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-content">
            <div class="brand">
                <h2>KATALOG PRODUK</h2>
            </div>
        </div>
    </nav>

    <div class="register-container">
        <h2>Register</h2>

        <form method="POST" action="/register">
            @csrf
            <input type="text" name="name" placeholder="Nama" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <a class="login-link" href="/login">Sudah punya akun? Login</a>
    </div>

</body>
</html>