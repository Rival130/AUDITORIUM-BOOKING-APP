const togbtn = document.getElementsByClassName('toggle-button')[0]
const navlinks = document.getElementsByClassName('links')[0]

togbtn.addEventListener('click', () =>{
    navlinks.classList.toggle('active')
})