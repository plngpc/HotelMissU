<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — HotelMissU</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="brand">🏨 HotelMissU Admin</div>
    <ul>
        <li><a href="index.php?page=admin&action=dashboard">📊 Dashboard</a></li>
        <li><a href="index.php?page=admin&action=reservations">📋 Reservations</a></li>
        <li><a href="index.php?page=admin&action=rooms">🛏️ Rooms</a></li>
        <li><a href="index.php?page=admin&action=guests">👥 Guests</a></li>
        <li><a href="index.php?page=admin&action=contacts">✉️ Contacts</a></li>
        <li><a href="index.php?page=admin&action=logout" 
               style="color:#ff6b6b;">🚪 Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="admin-content">
    <h2 style="color:#1a1a2e; margin-bottom:5px;">📊 Dashboard</h2>
    <p style="color:#666; margin-bottom:25px;">
        Welcome back, <?php echo $_SESSION['admin_name']; ?>!
    </p>

    <!-- Stat Cards -->
    <div class="stat-cards">
        <div class="stat-card">
            <h2><?php echo $stats['reservations']; ?></h2>
            <p>Total Reservations</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $stats['rooms']; ?></h2>
            <p>Total Rooms</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $stats['guests']; ?></h2>
            <p>Total Guests</p>
        </div>
        <div class="stat-card">
            <h2>₱<?php echo number_format($stats['revenue'], 2); ?></h2>
            <p>Total Revenue</p>
        </div>
    </div>

    <!-- Reservations by Status -->
    <div style="background:#fff; border-radius:10px; padding:25px; 
                box-shadow:0 2px 10px rgba(0,0,0,0.08);">
        <h3 style="color:#1a1a2e; margin-bottom:15px;">Reservations by Status</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $statuses = ['Pending','Confirmed','Checked-In','Checked-Out','Cancelled'];
                foreach ($statuses as $status):
                    $count = $stats['by_status'][$status] ?? 0;
                ?>
                <tr>
                    <td><?php echo $status; ?></td>
                    <td><?php echo $count; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>