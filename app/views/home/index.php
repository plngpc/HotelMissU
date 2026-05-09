<?php require_once 'app/views/layout/header.php'; ?>

<!-- HERO -->
<div class="hero">
    <div style="font-size:4rem; margin-bottom:20px; 
                animation: float 3s ease-in-out infinite;
                position:relative; z-index:1;">🏨</div>
    <h1>Welcome to HotelMissU</h1>
    <p>Your luxury home away from home — Taguig City, Philippines</p>
    <div class="hero-badges">
        <span>⭐ 5-Star Luxury</span>
        <span style="color:#555;">|</span>
        <span>🛏️ 7 Room Types</span>
        <span style="color:#555;">|</span>
        <span>📍 BGC, Taguig</span>
    </div>
    <a href="index.php?page=reservation" class="btn-primary">
        🗓️ &nbsp;Book Your Stay
    </a>
</div>

<!-- ROOMS -->
<div class="section">
    <h2 class="section-title">Our Featured Rooms</h2>
    <p class="section-subtitle">
        Choose from our wide selection of premium rooms and suites
    </p>
    <div class="rooms-grid">
        <?php foreach ($rooms as $room): ?>
        <div class="room-card">
            <div class="room-card-img">
                <?php
                $icons = [
                    'Standard'     => '🛏️',
                    'Deluxe'       => '🌟',
                    'Suite'        => '👑',
                    'Presidential' => '💎',
                ];
                echo $icons[$room['room_type']] ?? '🏨';
                ?>
            </div>
            <div class="room-card-body">
                <h3>Room <?php echo $room['room_number']; ?>
                    — <?php echo $room['room_type']; ?></h3>
                <p class="price">
                    ₱<?php echo number_format($room['price'], 2); ?>/night
                </p>
                <p>👥 Capacity: <?php echo $room['capacity']; ?> guests</p>
                <p><?php echo $room['description']; ?></p>
                <br>
                <?php if ($room['is_available']): ?>
                    <a href="index.php?page=reservation" 
                       class="btn-primary" 
                       style="font-size:0.9rem; padding:10px 25px;">
                        Book Now
                    </a>
                <?php else: ?>
                    <span style="color:#dc3545; font-weight:600;">
                        ❌ Not Available
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- WHY CHOOSE US -->
<div class="section-alt">
    <h2 class="section-title-light">Why Choose HotelMissU?</h2>
    <p class="section-subtitle-light">
        Experience world-class luxury at every turn
    </p>
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon">🌟</div>
            <h3>5-Star Service</h3>
            <p>World-class hospitality and personalized service at every step</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🍽️</div>
            <h3>Fine Dining</h3>
            <p>3 award-winning restaurants serving local and international cuisine</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💆</div>
            <h3>Spa & Wellness</h3>
            <p>Full-service spa, sauna, and state-of-the-art fitness center</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🏊</div>
            <h3>Infinity Pool</h3>
            <p>Rooftop infinity pool with stunning panoramic city views</p>
        </div>
    </div>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>