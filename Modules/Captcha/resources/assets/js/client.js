let captchaReloadEls = document.querySelectorAll('.reload-captcha-btn');
if(captchaReloadEls.length) {
    captchaReloadEls.forEach(btn => {
        btn.addEventListener('click',e =>{
            const codeAttr=btn.getAttribute('data-for');
            const imgEl=document.querySelector(`img[data-id="${codeAttr}"]`)
            e.preventDefault();
            btn.classList.add('rotate-180')

            try {
                axios.post('/captcha/reload', {},
                    {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'content-type': 'text/json',
                        }
                    }
                ).then(function (response) {
                    imgEl.src=response.data.data;
                })
                    .catch(function (res) {
                        console.error(res)
                    }).finally(function (){
                    btn.classList.remove('rotate-180')
                })
            } catch (e) {
                console.error(e);
            }
        })
    })
}
