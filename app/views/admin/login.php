<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — HotelMissU</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body style="background:#1a1a2e; display:flex; justify-content:center; 
             align-items:center; min-height:100vh;">

<div class="form-section" style="width:400px;">
    <div style="text-align:center; margin-bottom:30px;">
        <div style="font-size:3rem;">🏨</div>
        <h2 style="color:#1a1a2e;">HotelMissU</h2>
        <p style="color:#666;">Admin Panel Login</p>
    </div>

    <?php if (isset($error)): ?>
    <div style="background:#f8d7da; color:#721c24; padding:12px; 
                border-radius:8px; margin-bottom:20px; text-align:center;">
        ❌ <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=admin&action=login">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" 
                   placeholder="Enter username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" 
                   placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn-submit">Login to Admin Panel</button>
    </form>

    <br>
    <p style="text-align:center; color:#999; font-size:0.85rem;">
        Default: admin / admin123
    </p>
    <br>
    <p style="text-align:center;">
        <a href="index.php?page=home" style="color:#e2b96f;">← Back to Website</a>
    </p>
</div>

</body>
</html>