<?php require_once 'app/views/layout/header.php'; ?>

<div class="section">
    <div class="form-section" style="text-align:center;">

        <div style="font-size: 5rem;">🎉</div>
        <h2 style="color:#1a1a2e; margin: 20px 0 10px;">Reservation Confirmed!</h2>
        <p style="color:#666; margin-bottom: 30px;">
            Thank you for choosing HotelMissU. Your reservation has been successfully submitted!
        </p>

        <div style="background:#f0f4ff; padding:25px; border-radius:10px; 
                    text-align:left; margin-bottom:30px;">
            <h3 style="color:#1a1a2e; margin-bottom:15px;">📋 Reservation Details</h3>
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="padding:8px; color:#666; width:40%;">Reservation ID:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        #<?php echo $reservation['id']; ?>
                    </td>
                </tr>
                <tr style="background:#fff;">
                    <td style="padding:8px; color:#666;">Guest Name:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        <?php echo $reservation['first_name'] . ' ' . $reservation['last_name']; ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px; color:#666;">Email:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        <?php echo $reservation['email']; ?>
                    </td>
                </tr>
                <tr style="background:#fff;">
                    <td style="padding:8px; color:#666;">Room:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        Room <?php echo $reservation['room_number']; ?> 
                        (<?php echo $reservation['room_type']; ?>)
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px; color:#666;">Check-In:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        <?php echo date('F d, Y', strtotime($reservation['check_in'])); ?>
                    </td>
                </tr>
                <tr style="background:#fff;">
                    <td style="padding:8px; color:#666;">Check-Out:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        <?php echo date('F d, Y', strtotime($reservation['check_out'])); ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px; color:#666;">Number of Guests:</td>
                    <td style="padding:8px; font-weight:700; color:#1a1a2e;">
                        <?php echo $reservation['num_guests']; ?>
                    </td>
                </tr>
                <tr style="background:#fff;">
                    <td style="padding:8px; color:#666;">Total Amount:</td>
                    <td style="padding:8px; font-weight:700; color:#e2b96f; font-size:1.2rem;">
                        ₱<?php echo number_format($reservation['total_amount'], 2); ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px; color:#666;">Status:</td>
                    <td style="padding:8px;">
                        <span class="badge badge-pending">Pending</span>
                    </td>
                </tr>
            </table>
        </div>

        <p style="color:#666; margin-bottom:25px;">
            We will send a confirmation email to 
            <strong><?php echo $reservation['email']; ?></strong> shortly.
        </p>

        <a href="index.php?page=home" class="btn-primary">Back to Home</a>

    </div>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>