function loadPage(page) {

    fetch('pages/' + page)
    .then(response => response.text())
    .then(data => {
        document.getElementById('content').innerHTML = data;
    });

}

function updateClock() {

    const now = new Date();

    const time = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    });

    const date = now.toLocaleDateString('id-ID');

    document.getElementById('clock').innerHTML = time;
    document.getElementById('date').innerHTML = date;
}

setInterval(updateClock, 1000);

updateClock();

function showRegister(){

    document
    .getElementById('loginForm')
    .classList.remove('active');

    document
    .getElementById('registerForm')
    .classList.add('active');
}

function showLogin(){

    document
    .getElementById('registerForm')
    .classList.remove('active');

    document
    .getElementById('loginForm')
    .classList.add('active');
}