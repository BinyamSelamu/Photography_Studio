
<?php
session_start();

// Protect dashboard
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

// Database connection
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

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // CSRF token
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    // Handle Approve and Reject
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $token = $_POST["csrf_token"] ?? "";

        if (!hash_equals($_SESSION["csrf_token"], $token)) {
            die("Invalid request. Please refresh the page.");
        }

        $bookingId = filter_input(
            INPUT_POST,
            "booking_id",
            FILTER_VALIDATE_INT
        );

        $newStatus = $_POST["status"] ?? "";

        if (!$bookingId || !in_array(
            $newStatus,
            ["Approved", "Rejected"],
            true
        )) {
            die("Invalid booking request.");
        }

        $update = $pdo->prepare(
            "UPDATE bookings
             SET status = ?
             WHERE id = ? AND status = 'Pending'"
        );

        $update->execute([$newStatus, $bookingId]);

        if ($update->rowCount() > 0) {
            $_SESSION["message"] =
                "Booking successfully " . strtolower($newStatus) . "!";
        } else {
            $_SESSION["message"] =
                "Booking was already processed or does not exist.";
        }

        header("Location: admin.php");
        exit();
    }

    // Search bookings
    $search = trim($_GET["search"] ?? "");

    if ($search !== "") {

        $stmt = $pdo->prepare(
            "SELECT * FROM bookings
             WHERE CAST(id AS CHAR) LIKE ?
             OR name LIKE ?
             OR email LIKE ?
             ORDER BY created_at DESC"
        );

        $searchTerm = "%" . $search . "%";

        $stmt->execute([
            $searchTerm,
            $searchTerm,
            $searchTerm
        ]);

    } else {

        $stmt = $pdo->query(
            "SELECT * FROM bookings ORDER BY created_at DESC"
        );

    }

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Count ALL bookings, not just search results
    $totalBookings = (int) $pdo->query(
        "SELECT COUNT(*) FROM bookings"
    )->fetchColumn();

    $pendingBookings = (int) $pdo->query(
        "SELECT COUNT(*) FROM bookings WHERE status = 'Pending'"
    )->fetchColumn();

    $approvedBookings = (int) $pdo->query(
        "SELECT COUNT(*) FROM bookings WHERE status = 'Approved'"
    )->fetchColumn();

    $rejectedBookings = (int) $pdo->query(
        "SELECT COUNT(*) FROM bookings WHERE status = 'Rejected'"
    )->fetchColumn();

} catch (PDOException $e) {
    die("Database connection failed.");
}

// Secure output
function clean($value) {
    return htmlspecialchars(
        $value ?? "",
        ENT_QUOTES,
        "UTF-8"
    );
}

// Notification
$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Nina Picture | Admin Dashboard</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        header {
            background: #171717;
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            color: #d4af78;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 90%;
            margin: 35px auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin-bottom: 10px;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 250px;
            box-shadow: 0 3px 12px #00000010;
        }

        .stat-card h3 {
            color: #777;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
            color: #b68b55;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        .table-container h2 {
            margin-bottom: 20px;
        }

        /* Search box */

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            max-width: 600px;
        }

        .search-form input {
            flex: 1;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            min-width: 0;
        }

        .search-btn {
            padding: 13px 22px;
            background: #b58b45;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-btn:hover {
            background: #967037;
        }

        .clear-btn {
            padding: 13px 18px;
            background: #555;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #171717;
            color: white;
        }

        tr:hover {
            background: #f9f5ef;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .actions form {
            display: inline;
        }

        .actions button {
            border: none;
            padding: 9px 12px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .approve-btn {
            background: #198754;
        }

        .reject-btn {
            background: #dc3545;
        }

        .notification {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .result-info {
            margin-bottom: 15px;
            color: #666;
        }

        @media (max-width: 600px) {

            .stats {
                flex-direction: column;
            }

            .stat-card {
                width: 100%;
            }

            .container {
                width: 95%;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form input {
                width: 100%;
                flex-basis: 100%;
            }
        }

    </style>

</head>

<body>

<header>

    <h2>NINA PICTURE</h2>

    <a href="index.html">← Visit Website</a>

</header>

<div class="container">

    <div class="welcome">

        <h1>Admin Dashboard</h1>

        <p>Welcome to Nina Picture Booking Management.</p>

    </div>

    <?php if ($message): ?>

        <div class="notification">
            <?php echo clean($message); ?>
        </div>

    <?php endif; ?>

    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p><?php echo $totalBookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Bookings</h3>
            <p><?php echo $pendingBookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Approved Bookings</h3>
            <p><?php echo $approvedBookings; ?></p>
        </div>

        <div class="stat-card">
            <h3>Rejected Bookings</h3>
            <p><?php echo $rejectedBookings; ?></p>
        </div>

    </div>

    <!-- Booking table -->

    <div class="table-container">

        <h2>Customer Booking Requests</h2>

        <!-- Search form -->

        <form method="GET" action="admin.php" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Search by name, email or booking ID..."
                value="<?php echo clean($search); ?>"
            >

            <button type="submit" class="search-btn">
                Search
            </button>

            <?php if ($search !== ""): ?>

                <a href="admin.php" class="clear-btn">
                    Clear
                </a>

            <?php endif; ?>

        </form>

        <p class="result-info">

            <?php if ($search !== ""): ?>

                Search results for:
                <strong><?php echo clean($search); ?></strong>
                — <?php echo count($bookings); ?> booking(s) found.

            <?php else: ?>

                Showing all bookings.

            <?php endif; ?>

        </p>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Message</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (count($bookings) > 0): ?>

                <?php foreach ($bookings as $booking): ?>

                    <?php

                    $status = $booking["status"] ?? "Pending";

                    $statusClass = strtolower($status);

                    if (!in_array(
                        $statusClass,
                        ["pending", "approved", "rejected"],
                        true
                    )) {
                        $statusClass = "pending";
                    }

                    ?>

                    <tr>

                        <td><?php echo clean($booking["id"]); ?></td>

                        <td><?php echo clean($booking["name"]); ?></td>

                        <td><?php echo clean($booking["email"]); ?></td>

                        <td><?php echo clean($booking["service"]); ?></td>

                        <td><?php echo clean($booking["phone"]); ?></td>

                        <td><?php echo clean($booking["booking_date"]); ?></td>

                        <td><?php echo clean($booking["message"]); ?></td>

                        <td><?php echo clean($booking["created_at"]); ?></td>

                        <td>

                            <span class="status <?php echo clean($statusClass); ?>">

                                <?php echo clean($status); ?>

                            </span>

                        </td>

                        <td>

                            <?php if ($status === "Pending"): ?>

                                <div class="actions">

                                    <!-- Approve -->

                                    <form method="POST" action="admin.php">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?php echo clean($_SESSION["csrf_token"]); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="booking_id"
                                            value="<?php echo clean($booking["id"]); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Approved"
                                        >

                                        <button
                                            type="submit"
                                            class="approve-btn"
                                        >
                                            Approve
                                        </button>

                                    </form>

                                    <!-- Reject -->

                                    <form method="POST" action="admin.php">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?php echo clean($_SESSION["csrf_token"]); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="booking_id"
                                            value="<?php echo clean($booking["id"]); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Rejected"
                                        >

                                        <button
                                            type="submit"
                                            class="reject-btn"
                                        >
                                            Reject
                                        </button>

                                    </form>

                                </div>

                            <?php else: ?>

                                <strong>Processed</strong>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="10" class="empty">

                        <?php if ($search !== ""): ?>

                            No bookings match your search.

                        <?php else: ?>

                            No bookings available yet.

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
