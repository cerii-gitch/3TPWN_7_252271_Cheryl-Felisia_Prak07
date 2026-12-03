
<?php
require_once __DIR__ . "/koneksi.php";

session_start();

if (isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id, nama, username, sandi, peran
         FROM pengguna
         WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $pengguna = mysqli_fetch_assoc($hasil);

    if ($pengguna && password_verify($password, $pengguna["sandi"])) {
        session_regenerate_id(true);

        $_SESSION["id"] = $pengguna["id"];
        $_SESSION["nama"] = $pengguna["nama"];
        $_SESSION["username"] = $pengguna["username"];
        $_SESSION["peran"] = $pengguna["peran"];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Perpus Mini</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1d4ed8, #60a5fa);
        }

        .kartu-login {
            width: 100%;
            max-width: 400px;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18);
        }

        .judul {
            text-align: center;
            margin-bottom: 28px;
        }

        .judul h1 {
            margin: 0 0 10px;
            color: #1d4ed8;
            font-size: 27px;
        }

        .judul p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .form-login label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-weight: bold;
            font-size: 14px;
        }

        .form-login input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .form-login input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }

        .form-login button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .form-login button:hover {
            background: #1e40af;
        }

        .pesan-error {
            margin-bottom: 18px;
            padding: 11px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 6px;
            color: #b91c1c;
            text-align: center;
            font-size: 14px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="kartu-login">

        <div class="judul">
            <h1>Masuk ke Perpus Mini</h1>
            <p>Silakan masuk untuk mengakses katalog buku.</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="pesan-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="form-login">

            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Masuk</button>

        </form>

        <div class="footer">
            Perpus Mini - Praktikum 07
        </div>

    </div>

</body>
</html>
