<?php
session_start();
require '../koneksaun.php';
include 'head.php';
?>

<body>
<?php
include 'navbar.php';
?>

<main class="page-body">
    <section class="main">
        <div class="content-card">
            <div class="header-booking">
                <img src="../img/logobooking.png" alt="Auditorium Booking Logo">
            </div>

            <h3 class="book-h3">Book Your Event</h3>
            <p class="section-sub">Fill out the event details below to request an auditorium reservation.</p>

            <form action="booking.php" method="POST" class="booking-form">
                <div class="field-group">
                    <label for="title">Event Title</label>
                    <input id="title" type="text" name="txttitle" required data-msg="Please enter the event title" placeholder="e.g. Engineering Seminar">
                </div>

                <div class="form-row-2">
                    <div class="field-group">
                        <label for="resp">Organizer Name</label>
                        <input id="resp" type="text" name="txtresp" required data-msg="Please enter the organizer" placeholder="Full Name">
                    </div>

                    <div class="field-group">
                        <label for="phnumber">Phone Number</label>
                        <input id="phnumber" type="text" name="txtphnumber" required data-msg="Please enter your Phone Number" placeholder="Phone Number">
                    </div>
                </div>

                <div class="field-group">
                    <label for="date">Event Date</label>
                    <input id="date" type="date" name="date" required data-msg="Please enter the date">
                </div>

                <div class="form-row-2">
                    <div class="field-group">
                        <label for="start">Start Time</label>
                        <input id="start" type="time" name="start" required data-msg="Please enter the starting time">
                    </div>

                    <div class="field-group">
                        <label for="end">End Time</label>
                        <input id="end" type="time" name="end" required data-msg="Please enter the ending time">
                    </div>
                </div>

                <div class="field-group">
                    <label for="desc">Description</label>
                    <input id="desc" type="text" name="txtdesc" required data-msg="Please enter the description" placeholder="Brief description of the event">
                </div>

                <div class="buttons">
                    <button type="submit" name="btnbook">Book Now</button>
                </div>
            </form>

            <div class="back">
                <a href="home.php">Fila</a>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <p>&copy; 2024 FECT Auditorium Booking &bull; <a href="logout.php">Log Out</a></p>
</footer>

</body>
</html>
