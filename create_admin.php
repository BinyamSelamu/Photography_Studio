<?php
$host = "localhost";
$dbname = "nina_picture";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $adminUsername = "admin";
    $adminPassword = "ChangeMe123!";

    $hashedPassword = password_hash(
        $adminPassword,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO admins (username, password)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$adminUsername, $hashedPassword]);

    echo "Admin account created successfully!";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>