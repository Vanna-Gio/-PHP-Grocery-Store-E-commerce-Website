let navbar = document.querySelector('.header .flex .navbar');
let menuBtn = document.querySelector('#menu-btn');

if (navbar && menuBtn) {
    menuBtn.onclick = () => {
        navbar.classList.toggle('active');
    };
    window.onscroll = () => {
        navbar.classList.remove('active');
    };
}
let profile = document.querySelector('.header .flex .profile');
let userBtn = document.querySelector('#user-btn');

if (profile && userBtn) {
    userBtn.onclick = () => {
        profile.classList.toggle('active');
    };
}

window.onscroll = () => {
    if (navbar) navbar.classList.remove('active');
    if (profile) profile.classList.remove('active');
};
