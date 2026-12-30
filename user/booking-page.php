<?php
require_once __DIR__ . '/../security.php';
app_require_user();
require '../koneksaun.php';
include 'head.php';
$bookingFlash = $_SESSION['booking_flash'] ?? null;
unset($_SESSION['booking_flash']);
?>

<body class="d-flex flex-column min-vh-100">
<?php
include 'navbar.php';
?>

<main class="flex-grow-1 py-4 py-md-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <img src="../img/logobooking.png" alt="Auditorium Booking Logo" height="72" class="mb-3">
                            <h1 class="h4 fw-bold mb-1">Book Your Event</h1>
                            <p class="text-body-secondary small mb-0">Fill out the event details below to request an auditorium reservation.</p>
                        </div>

                        <form action="booking.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(app_csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                            <?php if (is_array($bookingFlash)) { ?>
                                <div class="alert alert-<?php echo ($bookingFlash['type'] ?? '') === 'success' ? 'success' : 'danger'; ?>" role="status"><?php echo htmlspecialchars((string)($bookingFlash['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php } ?>
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold small">Event Title</label>
                                <input id="title" type="text" class="form-control" name="txttitle" required data-msg="Please enter the event title" placeholder="e.g. Engineering Seminar">
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-sm-6">
                                    <label for="resp" class="form-label fw-semibold small">Organizer Name</label>
                                    <input id="resp" type="text" class="form-control" name="txtresp" required data-msg="Please enter the organizer" placeholder="Full Name">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="phnumber" class="form-label fw-semibold small">Phone Number</label>
                                    <input id="phnumber" type="text" class="form-control" name="txtphnumber" required data-msg="Please enter your Phone Number" placeholder="Phone Number">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label fw-semibold small">Event Date</label>
                                <input id="date" type="date" class="form-control" name="date" required data-msg="Please enter the date">
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-sm-6">
                                    <label for="start" class="form-label fw-semibold small">Start Time</label>
                                    <input id="start" type="time" class="form-control" name="start" required data-msg="Please enter the starting time">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="end" class="form-label fw-semibold small">End Time</label>
                                    <input id="end" type="time" class="form-control" name="end" required data-msg="Please enter the ending time">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="desc" class="form-label fw-semibold small">Description</label>
                                <input id="desc" type="text" class="form-control" name="txtdesc" required data-msg="Please enter the description" placeholder="Brief description of the event">
                            </div>

                            <button type="submit" name="btnbook" class="btn btn-primary w-100 py-2 fw-semibold">Book Now</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="home.php" class="btn btn-link text-decoration-none text-body-secondary fw-semibold">Fila</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
    <div class="container">
        <p class="mb-0">&copy; 2024 FECT Auditorium Booking</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
