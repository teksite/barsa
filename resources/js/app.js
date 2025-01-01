import './bootstrap.js';
import iconSetter from "../../Modules/Main/resources/assets/js/icon.js";
import Swal from "sweetalert2";
import videoPlayer from "./academy.js"
import {CommentSection} from './comment.js';
import AOS from 'aos';
import 'aos/dist/aos.css';


AOS.init({
    disable: 'mobile'
});

// Global Data
const CURRENT_URL = window.location.href;
const CURRENT_PATH = window.location.pathname;
const baseUrl = `${window.location.protocol}//${window.location.host}`;


// Loader //
const loader = `<svg class="animate-spin h-8 -8 text-blue-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="" cx="12" cy="12" r="10" stroke="#fff" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

// Errors //
const errorItems = document.querySelectorAll('#errorList .errorList-item');
if (errorItems.length > 0) {
    errorItems.forEach((item, index) => {
        setTimeout(() => {
            item.remove();
        }, (index + 1) * 3000);
    });
}

// offline - online status //
function updateOnlineStatusToOffline() {
    const statusDiv = `<div dir="ltr" id="statusLine" style="position: fixed;top: 0;width:100%;z-index: 999999;;text-align: center;font-size: 12px;font-weight: bold;color: white;background-color: red">You are offline. Check your connection.</div>`;
    document.body.insertAdjacentHTML('afterbegin', statusDiv);
    window.removeEventListener('offline', updateOnlineStatusToOffline)
    window.addEventListener('online', updateOnlineStatusToOnline);
}

function updateOnlineStatusToOnline() {

    const statusDiv = document.getElementById('statusLine');
    if (statusDiv) {
        statusDiv.textContent = 'You are back!';
        statusDiv.style.backgroundColor = 'green'
        setTimeout(function () {
            statusDiv.remove();
        }, 2500);
    }
    window.removeEventListener('online', updateOnlineStatusToOnline)
    window.addEventListener('offline', updateOnlineStatusToOffline);

}

// Event listeners for online and offline events
window.addEventListener('online', updateOnlineStatusToOnline);
window.addEventListener('offline', updateOnlineStatusToOffline);


// Ajax Forms //
const forms = document.querySelectorAll('form.collect-data-form');
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function setSubmitButtonState(button, text, isDisabled) {
    button.innerHTML = text;
    button.disabled = isDisabled;
}

// Add validation error highlighting to invalid fields
function highlightInvalidFields(form, messages) {
    // Clear previous error classes
    form.querySelectorAll('.border-red-600').forEach(input => input.classList.remove('border-red-600'));
    // Add "border-red-600" class to fields with validation errors
    Object.keys(messages).forEach(key => {
        const input = form.querySelector(`[name="${key}"]`);
        if (input) input.classList.add('border-red-600', 'border');
    });
}

// Error handling function
function handleError(form, responseEl, messages) {

    highlightInvalidFields(form, messages);

    if (messages) {
        const errorList = Object.entries(messages)
            .filter(([key]) => key !== 'formpot')
            .map(([, message]) => `<li>${message}</li>`)
            .join('');
        responseEl.innerHTML = `<ul class="text-red-600 font-bold mt-3">${errorList}</ul>`;
    } else {
        responseEl.innerHTML = '<span class="text-red-900 font-bold mt-3">در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید</span>';
    }
}


//Required mark
const requiredInputs = document.querySelectorAll('input[required]');
if (requiredInputs.length) {
    requiredInputs.forEach(requiredInput => {
        let inputId = requiredInput.getAttribute('id');
        let labelEl = document.querySelector(`label[for="${inputId}"]`);

        labelEl.innerHTML = labelEl.innerText + '<span class="text-red-600">*</span>';
    })
}

// Success and error alerts using Swal
async function showAlert(title, icon, timer = 5000) {
    await Swal.fire({title, icon, timer});
}

// Reset form and optional selected item box
function resetForm(form) {
    form.reset();
    const selectedBox = form.querySelector('#selected_item');
    if (selectedBox) selectedBox.innerHTML = '';
}

// AJAX submission handler
async function submitForm(e, form, submitBtn, primaryBtnText) {
    e.preventDefault();
    setSubmitButtonState(submitBtn, 'Loading...', true);
    const recaptchaImgEl = form.querySelector('img.recaptcha-image');

    let responseEl = form.querySelector('.responseEl');
    if (!responseEl) {
        responseEl = document.createElement('div');
        responseEl.className = 'p responseEl';
        form.appendChild(responseEl);
    }
    responseEl.innerHTML = '<span class="text-green-600 font-bold text-sm mt-3">لطفا صبر کنید</span>';

    const AjaxURL = `/ajax${new URL(form.getAttribute('action')).pathname}`;
    const formData = new FormData(form);

    try {
        const response = await axios.post(AjaxURL, formData);
        responseEl.innerHTML = '<span class="text-green-600 font-bold text-sm mt-3">با موفقیت انجام شد</span>';
        resetForm(form);
        await showAlert('با موفقیت انجام شد', "success");
        const formBoxParent = form.closest('.form-box');

        if (formBoxParent) {
            successFormSchema(formBoxParent);


        }
        if(form.classList.contains('fromDownloadRequest')){
            const successEvent = new CustomEvent("formDownloadRequestSucceed" ,{
                detail: { form }
            });
            window.dispatchEvent(successEvent);
        }


    } catch (error) {
        if (error.response?.status === 422) {
            handleError(form, responseEl, error.response.data.messages);
            await showAlert('موارد مورد نیاز را به درستی وارد کنید', "warning");


        } else {
            await showAlert('در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید', "error");
        }
    } finally {
        setSubmitButtonState(submitBtn, primaryBtnText, false);
        await changeRecaptcha(recaptchaImgEl);
    }
}
const handleFormDownloadRequestSucceed = function (event){
        const form =event.detail.form;
        if (form.hasAttribute('data-for')){
            const boxData= document.getElementById(form.getAttribute('data-for'));
            if (boxData){
                const base64Encoded= boxData.getAttribute('data-target')
                if (base64Encoded){
                    const fileURL=atob(base64Encoded);
                    boxData.innerHTML=`<a class="primary-solid text-center block w-full mt-6" download href="${fileURL}">دانلود فایل</a>`

                }
            }
        }
        window.removeEventListener('formDownloadRequestSucceed' , handleFormDownloadRequestSucceed);
}
window.addEventListener("formDownloadRequestSucceed", handleFormDownloadRequestSucceed);

// Attach event listeners to forms
forms.forEach(form => {
    const submitBtn = form.querySelector('button[type="submit"]');
    const primaryBtnText = submitBtn.innerHTML;

    form.addEventListener('submit', (e) => submitForm(e, form, submitBtn, primaryBtnText));
});

function successFormSchema(el) {
    el.innerHTML = `<div class="flex flex-col items-center justify-center gap-6 text-green-600 mt-12">
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-1/3">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
</svg>
 <span class="text-green-600 font-bold text-2xl">
    فرم با موفقیت ثبت شد
</span>
</div>`;
}

// DEMO Form
class SoftwareSelector {
    constructor(formSelector, selectedBoxSelector) {
        this.form = document.querySelector(formSelector);
        this.selectedBox = document.querySelector(selectedBoxSelector);
        this.softwareList = [];

        if (this.form && this.selectedBox) {
            this.softwareInputs = this.form.querySelectorAll('.softwareInput');
            this.addInputListeners();
        }
    }

    addInputListeners() {
        this.softwareInputs.forEach(inputEl => {
            inputEl.addEventListener('change', () => this.handleInputChange(inputEl));
        });
    }

    handleInputChange(inputEl) {
        this.updateSoftwareList(inputEl);
        this.handleParentChildRelations(inputEl);
        this.renderSelectedSoftware();
    }

    updateSoftwareList(inputEl) {
        const valName = inputEl.getAttribute('value');
        if (inputEl.checked) {
            this.softwareList.push(valName);
        } else {
            this.softwareList = this.softwareList.filter(item => item !== valName);
        }
    }

    handleParentChildRelations(inputEl) {
        if (inputEl.hasAttribute('data-parent')) {
            this.toggleChildInputs(inputEl);
        } else if (inputEl.hasAttribute('data-parent-id')) {
            this.uncheckParent(inputEl);
        }
    }

    toggleChildInputs(parentInput) {
        const parentId = parentInput.getAttribute('data-parent');
        const childInputs = this.form.querySelectorAll(`[data-parent-id="${parentId}"]`);

        childInputs.forEach(childInput => {
            if (parentInput.checked) {
                this.uncheckAndDisable(childInput);
            } else {
                this.enableInput(childInput);
            }
        });
    }

    uncheckAndDisable(inputEl) {
        inputEl.checked = false;
        inputEl.disabled = true;
        this.updateSoftwareList(inputEl); // Remove child from the software list if unchecked
    }

    enableInput(inputEl) {
        inputEl.disabled = false;
    }

    uncheckParent(childInput) {
        const parentId = childInput.getAttribute('data-parent-id');
        const parentInput = this.form.querySelector(`input[data-parent="${parentId}"]`);

        if (parentInput && parentInput.checked) {
            parentInput.checked = false;
            this.updateSoftwareList(parentInput);
            this.toggleChildInputs(parentInput);
        }
    }

    renderSelectedSoftware() {
        this.selectedBox.innerHTML = this.softwareList.map(item =>
            `<div class="mx-1 text-xs inline-flex gap-1 items-center p-1 rounded-2xl bg-gray-200 removeSoftwareBtnBox">${item}
                <button type="button" class="removeSoftwareBtn border-s border-gray-700 text-red-700 px-1" data-target="${item}">X</button>
            </div>`
        ).join('');

        this.addRemoveButtonListeners();
    }

    addRemoveButtonListeners() {
        const removeSoftwareBtns = this.selectedBox.querySelectorAll('.removeSoftwareBtn');
        removeSoftwareBtns.forEach(btn => {
            btn.addEventListener('click', (e) => this.handleRemoveSoftware(e, btn));
        });
    }

    handleRemoveSoftware(e, btn) {
        e.preventDefault();
        const targetName = btn.getAttribute('data-target');
        const targetInput = this.form.querySelector(`input[value="${targetName}"]`);

        if (targetInput) {
            targetInput.checked = false;
            this.updateSoftwareList(targetInput);

            if (targetInput.hasAttribute('data-parent')) {
                this.toggleChildInputs(targetInput); // Re-enable child inputs when parent is removed
            }
        }

        btn.parentElement.remove(); // Remove from the DOM
    }
}


// Change recaptcha //
async function changeRecaptcha(recaptchaImgEl) {
    if (recaptchaImgEl) {
        try {
            const response = await axios.post('/ajax/captcha/reload', {}, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                }
            });
            recaptchaImgEl.src = response.data.data;
        } catch (error) {
            console.error('Error reloading captcha:', error);
        }
    }
}

// Content list in Posts pages //
const bodyArticle = document.querySelector('#bodyArticle');
if (bodyArticle) {
    const headings = bodyArticle.querySelectorAll('h1, h2, h3');
    if (headings.length > 1) {
        const contentTableEl = bodyArticle.querySelector('#tableContent');
        const tocList = document.createElement('ul');
        tocList.classList.add('list-disc', 'list-inside', 'space-y-1', 'text-sm');
        tocList.setAttribute('aria-label', 'Table of Contents');


        let counterPostHeading = 1
        headings.forEach((heading, index) => {
            if (!heading.id) {
                heading.id = `heading-${counterPostHeading}`;
                counterPostHeading++
            }

            const listItem = document.createElement('li');
            const link = document.createElement('a');
            link.classList.add('hover:text-secondary-600');

            link.textContent = heading.textContent;
            link.href = `#${heading.id}`;
            link.setAttribute('aria-label', `Jump to ${heading.textContent}`);

            // Set indentation based on heading level
            const indentLevel = parseInt(heading.tagName.charAt(1)) - 1;

            listItem.appendChild(link);
            tocList.appendChild(listItem);
        });

        contentTableEl.appendChild(tocList);
    }
}


//Certificate
let sampleItemEls = document.querySelectorAll('.sample-item')
if (sampleItemEls.length) {
    let titleEl = document.getElementById('modal-title');

    let imagesBox = document.getElementById('modal-body');

    sampleItemEls.forEach(sampleItemEl => {
        sampleItemEl.addEventListener('click', event => {
            event.preventDefault();

            let imgSrc = sampleItemEl.querySelector('img').getAttribute('src');

            let title = sampleItemEl.querySelector('.title').innerText;

            imagesBox.innerHTML = `<img alt="${title}" src="${imgSrc}" class="w-full h-auto" width="400" height="900">`;

            titleEl.innerText = title;
        });
    })

}

// Certification //
let filterDataEls = document.querySelectorAll('.filter-data'),
    filterItemEls = document.querySelectorAll('.filter-item');
if (filterDataEls.length && filterItemEls.length) {
    filterDataEls.forEach(filterDataEl => {
        filterDataEl.addEventListener('click', e => {
            e.preventDefault();

            filterDataEls.forEach(filterData => {
                filterData.classList.remove('active', 'bg-blue-700', '!text-white');

            });
            filterDataEl.classList.add('active', 'bg-blue-700', '!text-white');


            let dataSet = filterDataEl.getAttribute('data-value');

            if (dataSet === 'all') {
                filterItemEls.forEach(filterItemEl => {
                    filterItemEl.style.opacity = 1;
                    setTimeout(() => {
                        filterItemEl.classList.remove('hidden')
                    }, 500);
                });
            } else if (dataSet !== 'all') {
                filterItemEls.forEach(filterItemEl => {
                    if (filterItemEl.getAttribute('data-for') !== dataSet) {
                        filterItemEl.style.opacity = 0;
                        setTimeout(() => {
                            filterItemEl.classList.add('hidden')
                        }, 500);
                    } else {
                        filterItemEl.style.opacity = 1;
                        setTimeout(() => {
                            filterItemEl.classList.remove('hidden')
                        }, 500);
                    }
                })
            }

        });
    });
}


// Autoplay //
function autoplayingVideos() {
    const autoplayVideos = document.querySelectorAll('video[autoplay]');
    if (autoplayVideos.length) {
        autoplayVideos.forEach(video => video.play());
    }
}

// Counter //
class Counter {
    constructor(counterEl) {
        this.counterEl = counterEl;
        this.start = parseInt(counterEl.getAttribute('data-count-start') ?? 0);
        this.end = parseInt(counterEl.getAttribute('data-count-end') ?? 100);
        this.speed = parseInt(counterEl.getAttribute('data-count-speed') ?? 1000); //ms
        this.textEl = counterEl.querySelector('.count');

        this.step = Math.abs(this.start - this.end) / this.speed < 0 ? Math.abs(this.start - this.end) / this.speed : 1;

        if (this.start > this.end) this.step = -this.step;

        this.time = (this.speed * this.step) / Math.abs(this.start - this.end);
    }

    startCounter() {
        const intervalId = setInterval(() => {
            this.start += this.step;

            if ((this.start >= this.end && this.step > 0) || (this.start <= this.end && this.step < 0)) {
                this.start = this.end;
                this.textEl.innerText = this.end;
                clearInterval(intervalId);
            } else {
                this.textEl.innerText = this.start;
            }
        }, this.time);
    }

    static makeCountUp(el) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.intersectionRatio > 0) {
                    new Counter(el).startCounter();
                    io.unobserve(entry.target);
                }
            });
        });
        io.observe(el);
    }

    static initialize() {
        const counterEls = document.querySelectorAll('.counterNumber');
        if (counterEls.length) {
            counterEls.forEach(Counter.makeCountUp);
        }
    }
}


// Typed Effect //
class TypedText {
    constructor(element, typingDelay = 100, erasingDelay = 100, newTextDelay = 1000) {
        this.element = element;
        this.typingDelay = typingDelay;
        this.erasingDelay = erasingDelay;
        this.newTextDelay = newTextDelay;
        this.textArray = this.getTextArray();
        this.textArrayIndex = 0;
        this.charIndex = 0;
        this.cursorSpan = document.createElement('span');
        this.cursorSpan.classList.add('cursor');
        this.element.appendChild(this.cursorSpan);

        setTimeout(() => this.type(), this.newTextDelay + 250);
    }

    getTextArray() {
        const textAttr = this.element.getAttribute('data-text');
        if (textAttr) {
            this.element.innerText = '';
            return textAttr.split(',');
        } else {
            return [this.element.innerText];
        }
    }

    type() {
        if (this.charIndex < this.textArray[this.textArrayIndex].length) {
            if (!this.cursorSpan.classList.contains("typing")) {
                this.cursorSpan.classList.add("typing");
            }
            this.element.textContent += this.textArray[this.textArrayIndex].charAt(this.charIndex);
            this.charIndex++;
            setTimeout(() => this.type(), this.typingDelay);
        } else {
            this.cursorSpan.classList.remove("typing");
            setTimeout(() => this.erase(), this.newTextDelay);
        }
    }

    erase() {
        if (this.charIndex > 0) {
            if (!this.cursorSpan.classList.contains("typing")) {
                this.cursorSpan.classList.add("typing");
            }
            this.element.textContent = this.textArray[this.textArrayIndex].substring(0, this.charIndex - 1);
            this.charIndex--;
            setTimeout(() => this.erase(), this.erasingDelay);
        } else {
            this.cursorSpan.classList.remove("typing");
            this.textArrayIndex++;
            if (this.textArrayIndex >= this.textArray.length) {
                this.textArrayIndex = 0;
            }
            setTimeout(() => this.type(), this.typingDelay + 1100);
        }
    }
}

const typedTextEls = document.querySelectorAll(".typed-text");
typedTextEls.forEach(el => new TypedText(el));


// Check if a Swiper container exists
if (document.querySelector('.swiper')) {
    // Dynamically import Swiper and its modules
    import('swiper').then(({default: Swiper}) => {
        import('swiper/modules').then(({Autoplay, Navigation}) => {
            // Import Swiper CSS dynamically
            Promise.all([
                import('swiper/css'),
                import('swiper/css/navigation'),
                import('swiper/css/pagination')
            ]).then(() => {
                // Initialize homepage slider
                new Swiper("#homepageSlider", {
                    modules: [Navigation, Autoplay],
                    slidesPerView: 1,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                });

                // Initialize homepage customers slider
                new Swiper("#homepageCustomers", {
                    modules: [Autoplay],
                    slidesPerView: 4,
                    loop: true,
                    autoplay: {
                        delay: 1000,
                        disableOnInteraction: false,
                    },
                });

                new Swiper("#customersSoftware", {
                    modules: [Autoplay],
                    slidesPerView: 4,
                    direction: 'horizontal',
                    loop: true,
                    autoplay:
                        {
                            delay: 3000,
                        },
                    freeMode: true,
                });

            });
        });
    }).catch(error => console.error('Error loading Swiper:', error));
}


document.addEventListener('DOMContentLoaded', () => {
    new CommentSection();
    new videoPlayer('/ajax/courses/save-time');
    new SoftwareSelector('#form-demo-software', '#selected_software');
    Counter.initialize();

    autoplayingVideos()
    iconSetter();
    updateOnlineStatusToOnline();
});


