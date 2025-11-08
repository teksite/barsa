import axios from 'axios';
import iconSetter from "./icon.js";
import Alpine from 'alpinejs'
import Swal from 'sweetalert2'
import RecaptchaHandler from '../../../Modules/Captcha/resources/js/app.js'

window.axios = axios;
window.Alpine = Alpine
import collapse from '@alpinejs/collapse'

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
Alpine.plugin(collapse);
Alpine.start();

function logoutHandler(selector = '.logoutBtn', formId = 'logoutForm') {
    const btnEls = document.querySelectorAll(selector);
    const form = document.getElementById(formId);
    if (form && btnEls.length) {
        btnEls.forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                form.submit();
            });
        });
    }

}

function confirmationAlert(title = "are you sure to proceed?") {
    return Swal.fire({
        icon: 'warning',
        title: title,
        showCancelButton: true,
        confirmButtonText: "yes",
        cancelButtonText: `no`,
        timer: 5000

    }).then((result) => {
        if (result.isConfirmed) {
            return true;
        } else {
            Swal.fire({
                icon: 'info',
                title: "noting happened",
                showConfirmButton: false,
                timer: 1500
            });
            return false
        }
    });
}

const deleteForms = document.querySelectorAll('.deltfrmItms');
deleteForms.forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        confirmationAlert().then(res => {
            if (res) form.submit();
        })
    })
});

document.addEventListener("DOMContentLoaded", function (event) {
    logoutHandler();
    new RecaptchaHandler();
    iconSetter();
});
