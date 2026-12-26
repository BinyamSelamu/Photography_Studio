
<?php
$host = "localhost";
$dbname = "nina_picture";
$username = "root";
$password = "";

try {
    // Connect to MySQL
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['date'] ?? '';
    $message = trim($_POST['message'] ?? '');

    // Validate required fields
    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $service === '' ||
        $phone === '' ||
        $date === ''
    ) {
        exit("Please enter valid booking information.");
    }

    // Save booking in database
    $sql = "INSERT INTO bookings
            (name, email, service, phone, booking_date, message)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $email,
        $service,
        $phone,
        $date,
        $message
    ]);

    echo "Your booking was submitted successfully! We will contact you soon.";

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Something went wrong. Please try again.";
}
?>
