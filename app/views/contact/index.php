<?php require_once 'app/views/layout/header.php'; ?>

<div class="section">
    <h2 class="section-title">Contact Us</h2>
    <p class="section-subtitle">We'd love to hear from you!</p>

    <?php if (isset($message) && $message === 'success'): ?>
    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; 
                max-width:800px; margin:0 auto 20px; text-align:center;">
        ✅ Your message has been sent successfully! We'll get back to you soon.
    </div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px; max-width:1000px; margin:0 auto;">

        <!-- Contact Info -->
        <div class="form-section">
            <h3>📍 Find Us</h3>
            <br>
            <p style="line-height:2;">
                <strong>Address:</strong><br>
                32nd Street, Bonifacio Global City,<br>
                Taguig, Metro Manila 1634<br><br>
                <strong>📞 Phone:</strong><br>
                +63 (2) 8888-9999<br>
                +63 917 123 4567<br><br>
                <strong>✉️ Email:</strong><br>
                info@hotelmissu.com<br><br>
                <strong>🕐 Front Desk Hours:</strong><br>
                Open 24/7 — Always at your service!
            </p>
            <br>
            <h3>🌐 Follow Us</h3>
            <br>
            <p style="line-height:2;">
                📘 Facebook: /HotelMissU<br>
                📸 Instagram: @HotelMissU<br>
                🐦 Twitter: @HotelMissU
            </p>
        </div>

        <!-- Contact Form -->
        <div class="form-section">
            <h3>✉️ Send Us a Message</h3>
            <br>
            <form method="POST" action="index.php?page=contact&action=store">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" 
                           placeholder="Juan Dela Cruz" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" 
                           placeholder="juan@email.com" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" 
                           placeholder="Inquiry about rooms...">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" 
                              placeholder="Type your message here..." 
                              required></textarea>
                </div>
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
        </div>

    </div>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>