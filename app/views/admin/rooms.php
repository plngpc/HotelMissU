<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms — HotelMissU Admin</title>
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
    <div style="display:flex; justify-content:space-between; 
                align-items:center; margin-bottom:25px;">
        <h2 style="color:#1a1a2e;">🛏️ Room Management</h2>
        <a href="index.php?page=admin&action=addRoom" 
           class="btn-primary">+ Add New Room</a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Room No.</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Price/Night</th>
                <th>Description</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rooms)): ?>
            <tr>
                <td colspan="8" style="text-align:center; color:#666;">
                    No rooms found.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($rooms as $room): ?>
            <tr>
                <td><?php echo $room['id']; ?></td>
                <td><?php echo $room['room_number']; ?></td>
                <td><?php echo $room['room_type']; ?></td>
                <td><?php echo $room['capacity']; ?> guests</td>
                <td>₱<?php echo number_format($room['price'], 2); ?></td>
                <td style="max-width:200px;">
                    <?php echo $room['description']; ?>
                </td>
                <td>
                    <?php if ($room['is_available']): ?>
                        <span class="badge badge-confirmed">✅ Yes</span>
                    <?php else: ?>
                        <span class="badge badge-cancelled">❌ No</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="index.php?page=admin&action=editRoom&id=<?php echo $room['id']; ?>"
                       style="background:#0d6efd; color:#fff; padding:5px 12px; 
                              border-radius:5px; text-decoration:none; 
                              font-size:0.85rem; margin-right:5px;">
                        ✏️ Edit
                    </a>
                    <a href="index.php?page=admin&action=deleteRoom&id=<?php echo $room['id']; ?>"
                       style="background:#dc3545; color:#fff; padding:5px 12px; 
                              border-radius:5px; text-decoration:none; font-size:0.85rem;"
                       onclick="return confirm('Are you sure you want to delete this room?')">
                        🗑️ Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>