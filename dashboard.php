<?php
require '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$conn = getConnection();

// Stats
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_payments = $conn->query("SELECT COUNT(*) as count FROM payments WHERE payment_status = 'paid'")->fetch_assoc()['count'];
$available_barbers = $conn->query("SELECT COUNT(*) as count FROM barbers WHERE availability_status = 'available'")->fetch_assoc()['count'];

// Recent bookings
$recent_bookings = $conn->query("
    SELECT b.*, u.name as user_name, br.name as barber_name, s.service_name 
    FROM bookings b 
    JOIN users u ON b.user_id = u.user_id 
    JOIN barbers br ON b.barber_id = br.barber_id
    JOIN services s ON b.service_id = s.service_id
    ORDER BY b.booking_id DESC LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <header>
        <nav>
            <h1>💈 Admin Dashboard</h1>
            <div>
                <a href="../dashboard.php">User View</a> | 
                <a href="../logout.php">Logout</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Admin Overview</h2>
            
            <div class="dashboard-grid">
                <div class="stat-card">
                    <h3><?= $total_bookings ?></h3>
                    <p>Total Bookings</p>
                </div>
                <div class="stat-card">
                    <h3><?= $total_payments ?></h3>
                    <p>Paid Payments</p>
                </div>
                <div class="stat-card">
                    <h3><?= $available_barbers ?></h3>
                    <p>Available Barbers</p>
                </div>
            </div>

            <div class="grid">
                <div>
                    <h3>Recent Bookings</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Service</th>
                                    <th>Barber</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bookings as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking['user_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['service_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['barber_name']) ?></td>
                                        <td><?= $booking['booking_date'] ?></td>
                                        <td><?= $booking['booking_time'] ?></td>
                                        <td><?= ucfirst($booking['status']) ?></td>
                                        <td>
                                            <a href="manage_booking.php?id=<?= $booking['booking_id'] ?>">Manage</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <h3>Quick Actions</h3>
                    <div class="card">
                        <a href="manage_barbers.php" class="btn" style="width: 100%; margin-bottom: 1rem;">Manage Barbers</a>
                        <a href="manage_users.php" class="btn" style="width: 100%;">Manage Users</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

