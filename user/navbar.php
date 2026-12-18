<nav class="head-nav" aria-label="User navigation">
    <div class="head-nav-inner">
        <a href="home.php" class="nav-brand-group">
            <div class="logosira">
                <img src="../img/fect.png" alt="FECT">
                <img src="../img/logofect.png" alt="FECT Logo">
            </div>
            <h4>AUDITORIUM BOOKING</h4>
        </a>

        <button type="button" class="user-nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <div class="links" id="userNavLinks">
            <a href="home.php">Home</a>
            <a href="booking-page.php">Book Now</a>
            <a href="detail-page.php">Details</a>
            <a href="profile-page.php">Profile</a>
            <a href="logout.php" class="logout-link">Log Out</a>
        </div>
    </div>
</nav>
<script>
(function() {
    var btn = document.querySelector('.user-nav-toggle');
    var links = document.getElementById('userNavLinks');
    if (btn && links) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var open = links.classList.toggle('active');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function(e) {
            if (links.classList.contains('active') && !links.contains(e.target) && !btn.contains(e.target)) {
                links.classList.remove('active');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    }
})();
</script>
