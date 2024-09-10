import Swiper from 'swiper';
import {Autoplay, Navigation, Pagination} from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import Swal from "sweetalert2";

import AOS from 'aos';
import 'aos/dist/aos.css'; // You can also use <link> for styles
AOS.init({
    // Global settings:
    disable: 'mobile'
});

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

// Ajax forms //
document.querySelectorAll('form.ajaxForm').forEach(form => {
    const submitBtn = form.querySelector('button[type="submit"]');
    const primaryBtnText = submitBtn.innerHTML;
    const responseElHTML = '<div class="p responseEl"></div>';

    submitBtn.addEventListener('click', async e => {
        e.preventDefault();

        submitBtn.innerHTML = loader;
        submitBtn.disabled = true;
        form.insertAdjacentHTML('beforeend', responseElHTML);
        const responseEl = form.querySelector('.responseEl');
        responseEl.innerHTML = '<span class="text-green-600 font-bold text-sm mt-3">لطفا صبر کنید</span>';

        const actionURL = form.getAttribute('action');
        const urlPath = new URL(actionURL).pathname;
        const AjaxURL = '/ajax' + urlPath;
        const formData = new FormData(form);

        try {
            const response = await axios.post(AjaxURL, formData);
            responseEl.innerHTML = '<span class="text-green-600 font-bold text-sm mt-3">با موفقیت انجام شد</span>';
            form.reset();
            await Swal.fire({
                title: 'با موفقیت انجام شد',
                icon: "success",
                timer: 5000,
            });
        } catch (error) {
            const { data } = error.response;
            const { messages } = data;
            if (messages) {
                const errorList = Object.entries(messages)
                    .filter(([key]) => key !== 'formpot')
                    .map(([, message]) => `<li>${message}</li>`)
                    .join('');
                responseEl.innerHTML = `<ul class="text-red-600 font-bold mt-3">${errorList}</ul>`;
            } else {
                responseEl.innerHTML = '<span class="text-red-900 font-bold mt-3">در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید</span>';
                await Swal.fire({
                    title: 'در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید',
                    icon: "error",
                    timer: 5000,
                });
            }
        } finally {
            submitBtn.innerHTML = primaryBtnText;
            submitBtn.disabled = false;
            await changeRecaptcha();
        }
    });
});

// Captcha //
async function changeRecaptcha() {
    const imgEl = document.querySelector('img.recaptcha-image');
    if (!!imgEl) {
        try {
            const response = await axios.post('/captcha/reload', {}, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'content-type': 'application/json',
                }
            });
            imgEl.src = response.data.data;
        } catch (error) {
            console.error('Error reloading captcha:', error);
        }
    }
}

// Job Opportunities //
const jobList = document.querySelector('#opportunities-list');
const jobSend = document.querySelector('.send');
const jobDescriptions = document.querySelectorAll('.opportunities-description');
if (jobList && jobDescriptions.length > 0) {
    let jobListHeight = jobList.offsetHeight;
    //let jobSendHeight = jobSend.offsetHeight;
    let jobDescriptionHeight = jobDescriptions[0].offsetHeight;

    let finalHeight = jobListHeight;

    jobDescriptions.forEach(jobDescription => {
        jobDescription.style.height = `${finalHeight}px`;
    });

    const jobOpportunityBtns = document.querySelectorAll('.send-cv-btn');
    const modalEL = document.querySelector('#ModalCV');

    if (jobOpportunityBtns.length > 0 && modalEL) {
        const modalTitle = modalEL.querySelector('#modalTitle');
        const modalInput = modalEL.querySelector('#jobTitle');
        const modalOpportunityIdInput = modalEL.querySelector('#opportunityId');

        jobOpportunityBtns.forEach(jobOpportunityBtn => {
            jobOpportunityBtn.addEventListener('click', e => {
                e.preventDefault();
                let jobTitle = jobOpportunityBtn.getAttribute('data-target');
                let opportunityId = jobOpportunityBtn.getAttribute('data-target-id');
                modalTitle.textContent = jobTitle;
                modalInput.value = jobTitle;
                modalOpportunityIdInput.value = opportunityId;
            });
        });
    }
}


// ACADEMY video //
import videoPlayer from "./academy.js"
const videoPManager = new videoPlayer(baseUrl + '/ajax' +CURRENT_PATH + '/time');

//Comment
import { CommentSection } from './comment.js';

/*      THEME      */



// General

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
            this.element.innerText='';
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



// Homepage
new Swiper("#homepageSlider", {
    modules: [Navigation ,Autoplay],
    slidesPerView: 1,
    loop:true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

});
new Swiper("#homepageCustomers", {
    modules: [Autoplay],
    slidesPerView: 4,
    loop:true,
    autoplay: {
        delay: 1000,
        disableOnInteraction: false,
    },
});

// Header => sticky
// let previousScrollPosition = window.pageYOffset || document.documentElement.scrollTop;
// let scrollingDirection = '';
// window.addEventListener('scroll', () => {
//     let currentScrollPosition = window.pageYOffset || document.documentElement.scrollTop;
//
//     if (currentScrollPosition > previousScrollPosition) {
//         if (scrollingDirection !== 'down') {
//             scrollingDirection = 'down';
//         }
//     } else if (currentScrollPosition < previousScrollPosition) {
//         if (scrollingDirection !== 'up') {
//             scrollingDirection = 'up';
//         }
//     }
//
//     previousScrollPosition = currentScrollPosition;
//
//     // const stickyHeader = document.querySelector('#headerSite');
//     const header = document.querySelector('#headerSite');
//     const reachedDis = window.scrollY > /*header.offsetTop +*/ 300;
//
//     if (scrollingDirection === 'down') {
//         if (window.scrollY >  400) {
//             header.classList.add('-translate-y-full');
//         }
//     } else {
//         header.classList.remove('-translate-y-full');
//     }
// });
//

// Software-Solutions Slider
const softwareList=document.querySelectorAll('.softwareList');
if (softwareList.length){
    softwareList.forEach(item=>{
        const swiperIdBox=item.id
        console.log(document.querySelector("#"+swiperIdBox+" .swiper-button-next"))
        new Swiper("#"+swiperIdBox+".softwareList", {
            modules: [Navigation, Pagination ,Autoplay],
            slidesPerView: 1,
            spaceBetween: 10,
            // centeredSlides: true,
            loop:true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next-"+swiperIdBox+".swiper-button-next",
                prevEl: ".swiper-button-prev-"+swiperIdBox+".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 20,
                },
                1400: {
                    slidesPerView: 4,
                    spaceBetween: 30,
                },
            },
        });

    })
}

// Counter
class Counter {
    constructor(counterEl) {
        this.counterEl = counterEl;
        this.start = parseInt(counterEl.getAttribute('data-count-start') ?? 0);
        this.end = parseInt(counterEl.getAttribute('data-count-end') ?? 100);
        this.speed = parseInt(counterEl.getAttribute('data-count-speed') ?? 1000); //ms
        this.textEl = counterEl.querySelector('.count');

        this.step = Math.abs(this.start - this.end) / this.speed < 0 ? Math.abs(this.start - this.end) / this.speed : 1;

        if (this.start > this.end)  this.step = -this.step;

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

// Certification
let filterDataEls = document.querySelectorAll('.filter-data'),
    filterItemEls = document.querySelectorAll('.filter-item');
if (filterDataEls.length && filterItemEls.length) {
    filterDataEls.forEach(filterDataEl => {
        filterDataEl.addEventListener('click', e => {
            e.preventDefault();

            filterDataEls.forEach(filterData => {
                filterData.classList.remove('active','bg-blue-700','!text-white');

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



//Post page

const bodyArticle=document.querySelector('#bodyArticle');
if(bodyArticle){
    const headings = bodyArticle.querySelectorAll('h1, h2, h3');
    if (headings.length > 2){
    const contentTableEl=bodyArticle.querySelector('#tableContent');
        contentTableEl.insertAdjacentHTML('afterbegin',`<span class="font-bold">لیست محتوا</span>`)
    const tocList = document.createElement('ul');
    tocList.classList.add('list-disc' ,'inside-list','space-y-1' ,'text-sm');
    tocList.setAttribute('aria-label', 'Table of Contents');


    let counterPostHeading = 1
    headings.forEach((heading, index) => {
        if (!heading.id) {
            heading.id =`heading-${counterPostHeading}`;
            counterPostHeading++
        }

        const listItem = document.createElement('li');
        const link = document.createElement('a');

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


//
function updateOnlineStatusToOffline() {
    const statusDiv = `<div dir="ltr" id="statusLine" style="position: fixed;top: 0;width:100%;z-index: 999999;;text-align: center;font-size: 12px;font-weight: bold;color: white;background-color: red">You are offline. Check your connection.</div>`;
    document.body.insertAdjacentHTML('afterbegin',statusDiv);
}
function updateOnlineStatusToOnline() {

    const statusDiv= document.getElementById('statusLine');
    if(statusDiv){
        statusDiv.textContent = 'You are back!';
        statusDiv.style.backgroundColor='green'
        setTimeout(function (){
            statusDiv.remove();
        } ,2500);
    }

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

const softwareSelector = new SoftwareSelector('#form-demo-software', '#selected_software');

function autoplayingVideos(){
    const autoplayVideos= document.querySelectorAll('video[autoplay]');
    if(autoplayVideos.length){
        autoplayVideos.forEach(video=>video.play());
    }


}
//
// Event listeners for online and offline events
window.addEventListener('online', updateOnlineStatusToOnline);
window.addEventListener('offline', updateOnlineStatusToOffline);

// const activeMenuItems = document.querySelectorAll('.active-menu-item');
//
// // Check if the activeMenuItem exists
//
// document.addEventListener('DOMContentLoaded', () => {
//     Counter.initialize();
//     new CommentSection();
//     autoplayingVideos()
// });

