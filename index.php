<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card dashboard-card">

    <div class="card-top">
   
    </div>

    <h1 class="dashboard-title">Dashboard</h1>
    <p class="dashboard-welcome">
        Welcome, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>!
       
    </p>

    <div class="divider"></div>

    <div class="dashboard-meta">
        <div class="meta-item">
            <div class="meta-label">Role</div>
            <div class="meta-value"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Status</div>
            <div class="meta-value">Authenticated</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Access</div>
            <div class="meta-value">Full</div>
        </div>
    </div>

    <a href="logout.php" class="btn-logout">Log Out</a>

</div>

</body>
</html>
