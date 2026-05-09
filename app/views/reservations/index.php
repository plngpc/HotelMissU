<?php require_once 'app/views/layout/header.php'; ?>

<div class="section">
    <h2 class="section-title">Make a Reservation</h2>
    <p class="section-subtitle">Fill out the form below to reserve your room</p>

    <!-- Date Search Form -->
    <div class="form-section" style="margin-bottom: 30px;">
        <h3>Step 1: Choose Your Dates</h3>
        <br>
        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="reservation">
            <div class="form-row">
                <div class="form-group">
                    <label>Check-In Date</label>
                    <input type="date" name="check_in" 
                        value="<?php echo $checkIn; ?>" 
                        min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Check-Out Date</label>
                    <input type="date" name="check_out" 
                        value="<?php echo $checkOut; ?>"
                        min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn-submit">Search Available Rooms</button>
        </form>
    </div>

    <!-- Available Rooms -->
    <?php if (!empty($rooms)): ?>
    <div class="form-section" style="margin-bottom: 30px;">
        <h3>Step 2: Select a Room</h3>
        <br>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Price/Night</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?php echo $room['room_number']; ?></td>
                    <td><?php echo $room['room_type']; ?></td>
                    <td><?php echo $room['capacity']; ?> guests</td>
                    <td>₱<?php echo number_format($room['price'], 2); ?></td>
                    <td><?php echo $room['description']; ?></td>
                    <td>
                        <button onclick="selectRoom(
                            '<?php echo $room['id']; ?>',
                            '<?php echo $room['room_number']; ?>',
                            '<?php echo $room['room_type']; ?>',
                            '<?php echo $room['price']; ?>'
                        )" class="btn-submit" style="width:auto; padding: 6px 16px;">
                            Select
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Guest Information Form -->
    <div class="form-section" id="guestForm" style="display:none;">
        <h3>Step 3: Enter Your Information</h3>
        <br>
        <div id="selectedRoom" style="background:#f0f4ff; padding:15px; 
             border-radius:8px; margin-bottom:20px; color:#1a1a2e; font-weight:600;">
        </div>
        <form method="POST" action="index.php?page=reservation&action=store">
            <input type="hidden" name="room_id" id="room_id">
            <input type="hidden" name="check_in" value="<?php echo $checkIn; ?>">
            <input type="hidden" name="check_out" value="<?php echo $checkOut; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" placeholder="Juan" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" placeholder="Dela Cruz" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="juan@email.com" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="09XX-XXX-XXXX">
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Your complete address">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Number of Guests</label>
                    <input type="number" name="num_guests" min="1" max="10" value="1" required>
                </div>
            </div>
            <div class="form-group">
                <label>Special Requests</label>
                <textarea name="special_requests" rows="3" 
                    placeholder="Any special requests or notes..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Confirm Reservation</button>
        </form>
    </div>

    <?php else: ?>
    <div class="form-section">
        <p style="text-align:center; color:#666;">
            No available rooms for the selected dates. Please try different dates.
        </p>
    </div>
    <?php endif; ?>
</div>

<script>
function selectRoom(id, number, type, price) {
    document.getElementById('room_id').value = id;
    document.getElementById('selectedRoom').innerHTML =
        '🛏️ Selected Room: <b>Room ' + number + ' (' + type + ')</b> — ₱' + 
        parseFloat(price).toLocaleString() + '/night';
    document.getElementById('guestForm').style.display = 'block';
    document.getElementById('guestForm').scrollIntoView({behavior: 'smooth'});
}
</script>

<?php require_once 'app/views/layout/footer.php'; ?>