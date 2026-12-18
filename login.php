
<?php
session_start();
include '../koneksi.php';

$error = '';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM admin
        WHERE username='$username'
        LIMIT 1
    ");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        if (
            password_verify($password, $data['password']) ||
            $password === $data['password']
        ) {
            $_SESSION['admin'] = $data['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin | VSTRANS</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    background: white;
    width: 90%;
    max-width: 430px;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #0f3b5c;
    margin-bottom: 8px;
    font-size: 28px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #334155;
}

input {
    width: 100%;
    padding: 13px;
    margin-bottom: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #0284c7;
}

button {
    width: 100%;
    padding: 13px;
    background: #0284c7;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #0369a1;
}

.btn-kembali {
    display: block;
    text-align: center;
    padding: 12px;
    margin-top: 15px;
    background: #e2e8f0;
    color: #334155;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.btn-kembali:hover {
    background: #cbd5e1;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
    text-align: center;
}

footer {
    text-align: center;
    margin-top: 25px;
    font-size: 12px;
    color: #94a3b8;
}
</style>
</head>

<body>

<div class="login-box">

    <h2>Login Admin</h2>

    <p class="subtitle">VSTRANS LABUAN BAJO</p>

    <?php if ($error != '') { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username"
        placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password"
        placeholder="Masukkan password" required>

        <button type="submit" name="login">
            LOGIN
        </button>

    </form>

    <a href="../index.php" class="btn-kembali">
        &#8592; Kembali ke Beranda
    </a>

    <footer>
        &copy; <?php echo date('Y'); ?> VSTRANS LABUAN BAJO
    </footer>

</div>

</body>
</html>
