<?php
session_start();

$host = "localhost";
$dbname = "nina_picture";
$username = "root";
$password = "";

$error = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $adminUsername = trim($_POST["username"] ?? "");
        $adminPassword = $_POST["password"] ?? "";

        $sql = "SELECT * FROM admins WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$adminUsername]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify(
            $adminPassword,
            $admin["password"]
        )) {
            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: admin.php");
            exit();

        } else {
            $error = "Invalid username or password!";
        }
    }

} catch (PDOException $e) {
    $error = "Database connection failed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Nina Picture</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #090909;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background: #121212;
            padding: 45px 40px;
            width: 90%;
            max-width: 400px;
            border-radius: 12px;
            border: 1px solid #292929;
        }

        .login-box h2 {
            text-align: center;
            color: #c9a45c;
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }

        .login-box .subtitle {
            text-align: center;
            color: #aaaaaa;
            font-size: 13px;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .login-box label {
            display: block;
            color: #c9a45c;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 45px !important;
        }

        #togglePassword {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 16px;
            user-select: none;
            color: #aaaaaa;
            transition: color 0.3s;
        }

        #togglePassword:hover {
            color: #c9a45c;
        }

        .login-box input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            background: #1d1d1d;
            border: 1px solid #444;
            color: white;
            font-family: inherit;
            font-size: 14px;
            border-radius: 6px;
            transition: border-color 0.3s;
        }

        .login-box input::placeholder {
            color: #777;
        }

        .login-box input:focus {
            outline: none;
            border-color: #c9a45c;
        }

        .login-box button {
            width: 100%;
            padding: 14px;
            background: #c9a45c;
            color: #090909;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background 0.3s, color 0.3s;
            margin-top: 10px;
        }

        .login-box button:hover {
            background: transparent;
            color: #c9a45c;
            border: 1px solid #c9a45c;
        }

        .error {
            color: #e74c3c;
            text-align: center;
            background: #2a1515;
            border: 1px solid #5c2a2a;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>NINA PICTURE</h2>
    <p style="text-align:center;">Admin Login</p>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="on">

        <input
            type="text"
            name="username"
            placeholder="Username"
            autocomplete="username"
            required
            autofocus
        >

        <div class="password-box">
    <input
        type="password"
        name="password"
        id="password"
        placeholder="Password"
        autocomplete="current-password"
        required
    >

    <span id="togglePassword" aria-label="Toggle password visibility">👁️</span>
</div>

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>