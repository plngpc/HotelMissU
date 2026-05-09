<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests — HotelMissU Admin</title>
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
    <h2 style="color:#1a1a2e; margin-bottom:25px;">👥 Guest List</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date Registered</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($guests)): ?>
            <tr>
                <td colspan="7" style="text-align:center; color:#666;">
                    No guests found.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($guests as $guest): ?>
            <tr>
                <td><?php echo $guest['id']; ?></td>
                <td><?php echo $guest['first_name']; ?></td>
                <td><?php echo $guest['last_name']; ?></td>
                <td><?php echo $guest['email']; ?></td>
                <td><?php echo $guest['phone'] ?? '—'; ?></td>
                <td><?php echo $guest['address'] ?? '—'; ?></td>
                <td><?php echo date('M d, Y', strtotime($guest['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>