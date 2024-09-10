const loader = ` <svg class="animate-spin h-8 -8 text-blue-700" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24">
            <circle class="" cx="12" cy="12" r="10" stroke="#fff" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>`;

const formEls = document.querySelectorAll('form.tkform');

//AjaxForm
const formAjaxEls = document.querySelectorAll('form.ajaxForm');
formAjaxEls.forEach(form => {
    let submitBtn = form.querySelector('button[type="submit"]');
    let btnText = submitBtn.innerHTML;
    let responseEl = form.querySelector('.response');

    submitBtn.addEventListener('click', e => {
        e.preventDefault();
        submitBtn.innerHTML = loader;
        submitBtn.disabled = true;
        responseEl.innerHTML = `<p class="text-primary-900 dark:text-gray-700 font-bold">لطفا کمی صبر نمایید</p>`;

        let formData = new FormData(form);
        axios.post('/ajax/form/store', formData)
            .then(function (response) {
                if (response.data.message === 'success') {
                    responseEl.innerHTML =
                        `<p class="text-green-950 dark:text-green-500 font-bold">
فرم با موفقیت ثبت شد. پس از بررسی درخوسا شما، در صورت لزوم با شما در اسرع وقت تماس گرفته خواهد شد
</p>`
                }else if(response.data.message ==='validation is failed'){
                    let errors= response.data.validations;

                    let errorList=`<ul class="text-red-900 dark:text-red-500 font-bold">`

                    for (let key in errors) {
                        errorList +=`<li>${errors[key]}</li>`
                    }
                    errorList +=`</ul>`
                    responseEl.innerHTML =errorList

                }
            })
            .catch(function (error) {
                responseEl.innerHTML =
                    `<p class="text-red-900 dark:text-red-500 font-bold">
در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید و‌یا از طریق راه‌های موجود در صفحه"
<a href='/contact-us'>تماس با ما</a>
" با همکاران ما تماس حاصل فرمایید.
</p>`
            })
            .finally(() => {
                submitBtn.innerHTML = btnText;
                submitBtn.disabled = false;

            });

    });
});
