import './main-bootstrap.js'
import Swal from "sweetalert2";
import TomSelect from "tom-select";
import 'tom-select/dist/css/tom-select.css';


//     DELETE BUTTON CONFIRMATION     //
let deleteItemBtnEls = document.querySelectorAll('.delete-item-btn');
if (deleteItemBtnEls.length) {
    deleteItemBtnEls.forEach(deleteItemBtnEl => {
        deleteItemBtnEl.addEventListener('click', event => {
            event.preventDefault();

            let targetId = deleteItemBtnEl.getAttribute('target')
            let target = document.getElementById(targetId);
            let targetLi = target.closest('tr') ?? target.closest('li') ?? target;
            if (!!targetLi) {
                targetLi.style.transition = "all 0.3s linear";
                targetLi.style.opacity = "0.2";
            }
            Swal.fire({
                icon: 'warning',
                title: 'حذف',
                text: 'از حذف این مورد مطمن هستید؟',
                showCancelButton: true,
                cancelButtonText: 'کنسل',
                confirmButtonText: 'بله',
            }).then((result) => {
                if (result.isConfirmed) {
                    target.submit();
                } else {
                    if (!!targetLi) {
                        targetLi.removeAttribute('style');
                    }
                }
            })

        })
    })
}


//     DELETE BUTTON CONFIRMATION     //
let deleteItems = document.querySelectorAll('.deleteItemBtn');
if (deleteItems.length) {
    deleteItems.forEach(deleteItem => {
        deleteItem.addEventListener('click', event => {
            event.preventDefault();

            let targetId = deleteItem.getAttribute('target')
            let target = document.getElementById(targetId);
            if (!!target) {
                target.style.transition = "all 0.3s linear";
                target.style.opacity = "0.2";
            }
            Swal.fire({
                icon: 'warning',
                title: 'حذف',
                text: 'از حذف این مورد مطمن هستید؟',
                showCancelButton: true,
                cancelButtonText: 'کنسل',
                confirmButtonText: 'بله',
            }).then((result) => {
                if (result.isConfirmed) {
                    target.remove();
                } else {
                    if (!!target) {
                        target.removeAttribute('style');
                    }
                }
            })

        })
    })
}


//for login slider
function Slider(carouselSlides) {
    const dotsSlide = document.querySelector('.dots-container');
    let currentSlide = 0;
    let currentIndexSlide = document.getElementsByClassName('active-slide')[0];
    if (!!currentIndexSlide) {
        currentSlide = currentIndexSlide.getAttribute('id')
    }
    const activeDot = function (slide) {
        document.querySelectorAll('.dot').forEach(dot => {
            dot.classList.remove('active');
            dot.removeAttribute('disabled')
        });
        document.querySelector(`.dot[data-slide="${slide}"]`).classList.add('active');
        document.querySelector(`.dot[data-slide="${slide}"]`).setAttribute('disabled', 'disabled');
    };
    activeDot(currentSlide);

    const changeSlide = function (slides) {
        carouselSlides.forEach((slide, index) =>
            (slide.style.transform = `translateX(${100 * (index - slides)}%)`));
    };
    changeSlide(currentSlide);


    dotsSlide.addEventListener('click', function (e) {
        if (e.target.classList.contains('dot')) {
            const slide = e.target.dataset.slide;
            changeSlide(slide);
            activeDot(slide);
        }
    });
}

const carouselSlides = document.querySelectorAll('.slide');
if (carouselSlides.length) {
    Slider(carouselSlides);
}


//     OTP AJAX     //
const sendTwoFactorBtnEls = document.querySelectorAll('.send2Factor');
if (sendTwoFactorBtnEls.length) {
    let forEl = document.querySelector('input[name="usage"]').value
    let typeEl = document.querySelector('input[name="type"]').value

    sendTwoFactorBtnEls.forEach(sendTwoFactorBtnEl => {
        sendTwoFactorBtnEl.addEventListener('click', e => {
            e.preventDefault();
            sendTwoFactorBtnEls.forEach(item => {
                item.disabled = true;
                item.classList.add('opacity-25')
            })
            let waitEl = document.getElementById('waitEl')
            waitEl.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin: auto; display: block;" width="60" height="60" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"><path d="M10 50A40 40 0 0 0 90 50A40 45 0 0 1 10 50" fill="#fff" stroke="none"><animateTransform attributeName="transform" type="rotate" dur="1.5384615384615383s" repeatCount="indefinite" keyTimes="0;1" values="0 50 52.5;360 50 52.5"></animateTransform></path></svg>`
            try {
                axios.post('/auth/send-otp', {
                        'usage': forEl,
                        'type': typeEl,
                        'via': sendTwoFactorBtnEl.value
                    },
                    {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'multipart/form-data'
                        }
                    }
                )
                    .then(function (response) {
                        waitEl.innerHTML = `<p class="text-xs bg-green-600 text-white">کد یک بار مصرف به ${sendTwoFactorBtnEl.value} ارسال شد</p>`

                    })
                    .catch(function (res) {
                        console.error(res);
                        waitEl.innerHTML = `
<p class="text-sm text-red-700 dark:text-red-400">
مشکلی بوجود آمده است لطفا دوباره تلاش کنید
</p>`
                    }).finally(() => {
                    sendTwoFactorBtnEls.forEach(item => {
                        item.disabled = false;
                        item.classList.remove('opacity-25')
                    })
                });
            } catch (e) {
                console.error(e);
            }
        })
    });
}


// Ajax upload image //

const uploadBtn = document.querySelector('#uploadFileBtn'),
    UploadedPath = document.querySelector('#uploadFilePath'),
    profileAvatarPreview = document.getElementById('profileAvatarPreview');

if (uploadBtn && UploadedPath) {
    uploadBtn.addEventListener('change', async e => {
        const file = uploadBtn.files[0];

        if (!file) return;

        const fileType = file.type;
        const mimeType = fileType.split('/')[0];
        const identifier = document.getElementById('userIdentifier');
        const id = identifier ? identifier.value : null

        // Log if the file is an image


        const formData = new FormData();
        // Append the file to the FormData object
        formData.append('file', file);
        formData.append('type', mimeType);
        formData.append('user', id);
        try {
            const response = await axios.post('/panel/ajax/upload-file', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            });
            if (response.data.data) {
                UploadedPath.value = response.data.data;
                if (profileAvatarPreview) profileAvatarPreview.src=response.data.data;

            } else {
                throw new Error('Parameter is not a number!');
            }
        } catch (error) {
            console.error('Error uploading file:', error);
        }
    });

}




