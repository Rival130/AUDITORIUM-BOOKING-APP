<?php
// include'valid.php';
include 'header.php';

$total_events = 0;
$confirmed_events = 0;
$total_users = 0;

$q1 = mysqli_query($konek, "SELECT COUNT(*) AS total FROM book");
if ($q1) { $r1 = mysqli_fetch_assoc($q1); $total_events = $r1['total']; }

$q2 = mysqli_query($konek, "SELECT COUNT(*) AS total FROM book WHERE status='accept'");
if ($q2) { $r2 = mysqli_fetch_assoc($q2); $confirmed_events = $r2['total']; }

$q3 = mysqli_query($konek, "SELECT COUNT(*) AS total FROM user");
if ($q3) { $r3 = mysqli_fetch_assoc($q3); $total_users = $r3['total']; }
?>

<section class="statistics">
    <div class="welcome-banner">
        <h1>Bem Vindu!</h1>
        <p>Manage FECT Auditorium bookings, confirm event schedules, and administer user accounts.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Bookings</span>
            <span class="stat-value"><?php echo (int)$total_events; ?></span>
            <a href="avizu_fosai.php" class="stat-link">View Lista Eventu &rarr;</a>
        </div>

        <div class="stat-card">
            <span class="stat-label">Confirmed Events</span>
            <span class="stat-value"><?php echo (int)$confirmed_events; ?></span>
            <a href="avizu_fosai.php" class="stat-link">Manage Confirmations &rarr;</a>
        </div>

        <div class="stat-card">
            <span class="stat-label">Registered Users</span>
            <span class="stat-value"><?php echo (int)$total_users; ?></span>
            <a href="user_fosai.php" class="stat-link">View Lista User &rarr;</a>
        </div>
    </div>

    <div class="admin-card">
        <div class="card-header-row">
            <h3>FECT Auditorium Overview</h3>
        </div>
        <img src="../img/auditorium.jpg" alt="FECT Auditorium" class="showcase-img">
    </div>
</section>

<?php include 'footer.php'; ?>
