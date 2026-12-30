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

<div class="container-fluid px-0 admin-dashboard" style="max-width: 1200px;">
    <div class="card admin-welcome bg-primary text-white border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h1 class="h3 fw-bold mb-1">Bem Vindu!</h1>
            <p class="text-white-75 mb-0">Manage FECT Auditorium bookings, confirm event schedules, and administer user accounts.</p>
        </div>
    </div>

    <div class="row g-3 mb-4 admin-stat-grid">
        <div class="col-12 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-body-secondary fw-semibold small mb-1">Total Bookings</div>
                    <div class="display-6 fw-bold text-primary mb-2"><?php echo (int)$total_events; ?></div>
                    <a href="avizu_fosai.php" class="small fw-semibold text-decoration-none">View Lista Eventu &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-body-secondary fw-semibold small mb-1">Confirmed Events</div>
                    <div class="display-6 fw-bold text-primary mb-2"><?php echo (int)$confirmed_events; ?></div>
                    <a href="avizu_fosai.php" class="small fw-semibold text-decoration-none">Manage Confirmations &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-uppercase text-body-secondary fw-semibold small mb-1">Registered Users</div>
                    <div class="display-6 fw-bold text-primary mb-2"><?php echo (int)$total_users; ?></div>
                    <a href="user_fosai.php" class="small fw-semibold text-decoration-none">View Lista User &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">
            <h2 class="h5 fw-bold mb-3">FECT Auditorium Overview</h2>
            <img src="../img/auditorium.jpg" alt="FECT Auditorium" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 420px;">
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
