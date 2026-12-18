<?php
session_start();
require '../koneksaun.php';
include 'head.php';
?>

<body>
<?php
include 'navbar.php';
?>

<section class="header-booking">
    <img src="../img/logobooking.png" alt="">
</section>

        <section class="main">
            <h3 class="book-h3">Book Your Event</h3>
            <form action="booking.php" method="POST">
                <input id="title" type="text" name="txttitle" required data-msg="Please enter the event title" placeholder="Title">
                <input id="resp" type="text" name="txtresp" required data-msg="Please enter the organizer" placeholder="Name">
                <input id="phnumber" type="text" name="txtphnumber" required data-msg="Please enter your Phone Number" placeholder="Phone Number">
                <input id="date" type="date" name="date" required data-msg="Please enter the date" placeholder="Date">
                <input id="start" type="time" name="start" required data-msg="Please enter the starting time" placeholder="Start">
                <input id="end" type="time" name="end" required data-msg="Please enter the ending time" placeholder="End">
                <input id="desc" type="text" name="txtdesc" required data-msg="Please enter the description" placeholder="Description">

                <div class="buttons">
                    <button type="submit" name="btnbook">Book Now</button>
                </div>
            </form>

            <div class="back">
                <a href="home.php">Fila</a>
            </div>
        </section>

</body>
</html>