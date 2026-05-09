<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations — HotelMissU Admin</title>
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
    <h2 style="color:#1a1a2e; margin-bottom:25px;">📋 All Reservations</h2>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Guest Name</th>
                <th>Room</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th>Guests</th>
                <th>Total</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservations)): ?>
            <tr>
                <td colspan="9" style="text-align:center; color:#666;">
                    No reservations found.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($reservations as $res): ?>
            <tr>
                <td>#<?php echo $res['id']; ?></td>
                <td>
                    <?php echo $res['first_name'] . ' ' . $res['last_name']; ?><br>
                    <small style="color:#999;"><?php echo $res['email']; ?></small>
                </td>
                <td>
                    Room <?php echo $res['room_number']; ?><br>
                    <small style="color:#999;"><?php echo $res['room_type']; ?></small>
                </td>
                <td><?php echo date('M d, Y', strtotime($res['check_in'])); ?></td>
                <td><?php echo date('M d, Y', strtotime($res['check_out'])); ?></td>
                <td><?php echo $res['num_guests']; ?></td>
                <td>₱<?php echo number_format($res['total_amount'], 2); ?></td>
                <td>
                    <?php
                    $badges = [
                        'Pending'     => 'badge-pending',
                        'Confirmed'   => 'badge-confirmed',
                        'Checked-In'  => 'badge-checkin',
                        'Checked-Out' => 'badge-checkout',
                        'Cancelled'   => 'badge-cancelled',
                    ];
                    $badge = $badges[$res['status']] ?? 'badge-pending';
                    ?>
                    <span class="badge <?php echo $badge; ?>">
                        <?php echo $res['status']; ?>
                    </span>
                </td>
                <td>
                    <form method="POST" 
                          action="index.php?page=admin&action=updateStatus">
                        <input type="hidden" name="id" 
                               value="<?php echo $res['id']; ?>">
                        <select name="status" 
                                style="padding:5px; border-radius:5px; 
                                       border:1px solid #ddd; margin-bottom:5px;">
                            <option value="Pending" 
                                <?php echo $res['status']==='Pending' ? 'selected' : ''; ?>>
                                Pending
                            </option>
                            <option value="Confirmed"
                                <?php echo $res['status']==='Confirmed' ? 'selected' : ''; ?>>
                                Confirmed
                            </option>
                            <option value="Checked-In"
                                <?php echo $res['status']==='Checked-In' ? 'selected' : ''; ?>>
                                Checked-In
                            </option>
                            <option value="Checked-Out"
                                <?php echo $res['status']==='Checked-Out' ? 'selected' : ''; ?>>
                                Checked-Out
                            </option>
                            <option value="Cancelled"
                                <?php echo $res['status']==='Cancelled' ? 'selected' : ''; ?>>
                                Cancelled
                            </option>
                        </select>
                        <button type="submit" class="btn-submit" 
                                style="width:auto; padding:5px 12px; font-size:0.8rem;">
                            Update
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>