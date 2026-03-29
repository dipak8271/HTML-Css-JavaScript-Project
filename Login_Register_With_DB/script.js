// const container = document.getElementById('container');
// const registerBtn = document.getElementById('register');
// const loginBtn = document.getElementById('login');
// const linkSignUpBtn = document.getElementById('linksign-up');
// const linkLoginBtn = document.getElementById('linklogin');


// registerBtn.addEventListener('click', () => container.classList.add("active"));
// linkSignUpBtn.addEventListener('click', () => container.classList.add("active"));

// loginBtn.addEventListener('click', () => container.classList.remove("active"));
// linkLoginBtn.addEventListener('click', () => container.classList.remove("active"));

// const activeForm = "<?php echo $_SESSION['active_form'] ?? ''; ?>";

// if(activeForm === 'register'){
//     container.classList.add("active");
// } else if(activeForm === 'login'){
//     container.classList.remove("active");
// }
document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById('container');

    const activeForm = "<?php echo $_SESSION['active_form'] ?? ''; ?>";

    if (activeForm === 'register') {
        container.classList.add("active");
    } else if (activeForm === 'login') {
        container.classList.remove("active");
    }
});

