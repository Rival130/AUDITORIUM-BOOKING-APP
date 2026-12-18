const togbtn = document.getElementsByClassName('toggle-button')[0];
const navlinks = document.getElementsByClassName('links')[0];

if (togbtn && navlinks) {
    togbtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isActive = navlinks.classList.toggle('active');
        togbtn.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    });

    document.addEventListener('click', (e) => {
        if (navlinks.classList.contains('active') && !navlinks.contains(e.target) && !togbtn.contains(e.target)) {
            navlinks.classList.remove('active');
            togbtn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && navlinks.classList.contains('active')) {
            navlinks.classList.remove('active');
            togbtn.setAttribute('aria-expanded', 'false');
        }
    });
}
