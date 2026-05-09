<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $room ? 'Edit Room' : 'Add Room'; ?> — HotelMissU Admin</title>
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
        <h2 style="color:#1a1a2e;">
            <?php echo $room ? '✏️ Edit Room' : '➕ Add New Room'; ?>
        </h2>
        <a href="index.php?page=admin&action=rooms" 
           class="btn-primary">← Back to Rooms</a>
    </div>

    <div class="form-section">
        <form method="POST" action="<?php echo $room 
            ? 'index.php?page=admin&action=editRoom' 
            : 'index.php?page=admin&action=addRoom'; ?>">

            <?php if ($room): ?>
            <input type="hidden" name="id" value="<?php echo $room['id']; ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_number" 
                           placeholder="e.g. 101" required
                           value="<?php echo $room['room_number'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Room Type</label>
                    <select name="room_type" required>
                        <?php
                        $types = ['Standard', 'Deluxe', 'Suite', 'Presidential'];
                        foreach ($types as $type):
                            $selected = isset($room) && $room['room_type'] === $type 
                                ? 'selected' : '';
                        ?>
                        <option value="<?php echo $type; ?>" <?php echo $selected; ?>>
                            <?php echo $type; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Capacity (guests)</label>
                    <input type="number" name="capacity" 
                           min="1" max="20" required
                           value="<?php echo $room['capacity'] ?? 2; ?>">
                </div>
                <div class="form-group">
                    <label>Price per Night (₱)</label>
                    <input type="number" name="price" 
                           min="0" step="0.01" required
                           value="<?php echo $room['price'] ?? ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" 
                          placeholder="Describe the room...">
                    <?php echo $room['description'] ?? ''; ?>
                </textarea>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_available" value="1"
                        <?php echo (!isset($room) || $room['is_available']) 
                            ? 'checked' : ''; ?>>
                    &nbsp; Room is Available
                </label>
            </div>

            <button type="submit" class="btn-submit">
                <?php echo $room ? '💾 Save Changes' : '➕ Add Room'; ?>
            </button>

        </form>
    </div>
</div>

</body>
</html>