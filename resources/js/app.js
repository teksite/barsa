import './bootstrap';
import iconSetter from "../../Lareon/CMS/resources/js/icon.js";
import RecaptchaHandler from '../../Lareon/Modules/Captcha/resources/js/app.js';
import Swal from 'sweetalert2'

// Global Data
const CURRENT_URL = window.location.href;
const CURRENT_PATH = window.location.pathname;
const baseUrl = `${window.location.protocol}//${window.location.host}`;
const loaderAnimation = `<svg class="loaderIcon animate-spin h-8 -8 text-blue-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="" cx="12" cy="12" r="10" stroke="#fff" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;


// START -- response alerts using Swal //
async function responseAlert(title, icon, timer = 5000) {
    await Swal.fire({title, icon, timer});
}

// END -- response alerts using Swal //


// START -- comment //
class CommentReplyHandler {
    static #selectors = {
        commentBtn: '.reply_comment_btn',
        modal: '#comment_modal',
        commentParent: '.comment_parent',
        commentAvatar: '.comment_avatar',
        commentAuthor: '.comment_author',
        commentMessage: '.comment_message',
        replyAvatar: '#replyToAvatar',
        replyAuthor: '#replyToAuthor',
        replyMessage: '#replyToMessage'
    };

    static init() {
        const buttons = document.querySelectorAll(this.#selectors.commentBtn);
        const modal = document.querySelector(this.#selectors.modal);

        if (!modal) return;

        buttons.forEach(btn =>
            btn.addEventListener('click', e => this.handleReplyClick(btn, modal))
        );
    }

    static handleReplyClick(btn, modal) {
        const parentId = btn.dataset.comment;
        const commentBoxId = btn.dataset.iteration;

        // Update parent input
        modal.querySelector(this.#selectors.commentParent).value = parentId;

        // Get comment data
        const commentBox = document.getElementById(commentBoxId);
        const {src: avatarSrc} = commentBox.querySelector(this.#selectors.commentAvatar);
        const author = commentBox.querySelector(this.#selectors.commentAuthor).textContent;
        const message = commentBox.querySelector(this.#selectors.commentMessage).innerHTML;

        // Update modal content
        const avatarModal = modal.querySelector(this.#selectors.replyAvatar);
        const authorModal = modal.querySelector(this.#selectors.replyAuthor);
        const messageModal = modal.querySelector(this.#selectors.replyMessage);

        avatarModal.src = avatarSrc;
        avatarModal.alt = author;
        authorModal.textContent = author;
        messageModal.innerHTML = message;
    }
}

// END -- comment //



//  START -- Form Handler
function initForms() {
    const forms = document.querySelectorAll('.formMode');
    if (!forms.length) return;

    forms.forEach(form => {
        // آدرس اکشن فرم رو برای ajax تغییر بده
        try {
            const url = new URL(form.action, window.location.origin);
            const pathParts = url.pathname.split('/').filter(Boolean);

            if (!pathParts.includes('ajax')) {
                pathParts.unshift('ajax'); // ajax را در ابتدای مسیر قرار می‌دهد
            }

            url.pathname = '/' + pathParts.join('/');
            form.action = url.toString();
        } catch (e) {
            console.warn('Invalid form action:', form.action, e);
        }


        // پیدا کردن یا ساختن response-box
        const responseEl = form.querySelector('.response-box') || (() => {
            const div = document.createElement('div');
            div.className = 'response-box mt-3';
            form.appendChild(div);
            return div;
        })();

        const submitBtn = form.querySelector('button[type="submit"]');
        const captchaImgEl = form.querySelector('.recaptcha-image');

        // کلاس‌ها و پیام‌ها
        const CLASS = {
            success: 'success-item text-green-600 text-sm mb-1',
            error: 'error-item text-red-500 text-sm mb-1',
            notFound: 'error-item text-red-500 text-sm mb-1',
            forbidden: 'error-item text-red-500 text-sm mb-1',
            errorBorder: ['error-border', 'ring-1', 'ring-red-400']
        };

        const MESSAGES = {
            success: 'با موفقیت انجام شد',
            validationError: 'موارد مورد نیاز را به درستی وارد کنید',
            serverError: 'در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید و یا با پشتیبانی تماس بگیرید ',
            other: 'مشکلی بوجود آمده لطفا دوباره تلاش کنید',
            notFound: 'فرم مورد نظر بصورت دائم یا موقت غیر فعال شده‌است',
            forbidden: 'شما اجازه دسترسی ثبت اطلاعات را ندارید',
        };

        // ارسال فرم با axios
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            responseEl.innerHTML = ''; // پاک کردن پیام‌های قبلی

            const formData = new FormData(form);
            submitBtn.disabled = true;
            submitBtn.classList.add('cursor-wait');
            submitBtn.insertAdjacentHTML('afterbegin', loaderAnimation);

            // حذف border خطاهای قبلی
            form.querySelectorAll('.error-border').forEach(el => {
                el.classList.remove(...CLASS.errorBorder);
            });

            try {
                const res = await axios.post(form.action, formData, {
                    headers: { 'Content-Type': 'multipart/form-data' },
                });

                if ([200, 201].includes(res.status)) {
                    const div = document.createElement('div');
                    div.className = CLASS.success;
                    div.textContent = MESSAGES.success;
                    responseEl.appendChild(div);

                    await responseAlert(MESSAGES.success, 'success');
                    form.reset();
                }
            } catch (error) {
                const errors = error.response?.data?.errors;
                const fragment = document.createDocumentFragment();

                if (error.response?.status === 422 && errors) {
                    for (const key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            const input = form.querySelector(`[name="${key}"]`);
                            if (input) input.classList.add(...CLASS.errorBorder);

                            const messages = Array.isArray(errors[key]) ? errors[key] : [errors[key]];
                            messages.forEach(msg => {
                                const div = document.createElement('div');
                                div.className = CLASS.error;
                                div.textContent = msg;
                                fragment.appendChild(div);
                            });
                        }
                    }
                    await responseAlert(MESSAGES.validationError, 'warning');
                } else if (error.response?.status === 500) {
                    const div = document.createElement('div');
                    div.className = CLASS.error;
                    div.textContent = MESSAGES.serverError;
                    fragment.appendChild(div);
                    await responseAlert(MESSAGES.serverError, 'error');
                }  else if (error.response?.status === 403) {
                    const div = document.createElement('div');
                    div.className = CLASS.forbidden;
                    div.textContent = MESSAGES.forbidden;
                    fragment.appendChild(div);
                    await responseAlert(MESSAGES.forbidden, 'error');
                }  else if (error.response?.status === 404) {
                    const div = document.createElement('div');
                    div.className = CLASS.notFound;
                    div.textContent = MESSAGES.notFound;
                    fragment.appendChild(div);
                    await responseAlert(MESSAGES.notFound, 'error');
                }else {
                    const div = document.createElement('div');
                    div.className = CLASS.error;
                    div.textContent = MESSAGES.other;
                    fragment.appendChild(div);
                    await responseAlert(MESSAGES.other, 'error');
                }

                responseEl.appendChild(fragment);
            } finally {
                submitBtn.disabled = false;
                submitBtn.classList.remove('cursor-wait');
                submitBtn.querySelector('svg.loaderIcon')?.remove();

                // ریفرش کپچا (در صورت وجود)
                if (captchaImgEl) {
                    try {
                        const src = await new RecaptchaHandler().fetchNewCaptcha();
                        captchaImgEl.src = src;
                    } catch (err) {
                        console.warn('Captcha refresh failed:', err);
                    }
                }
            }
        });
    });
}
// ٍEnd Form

// START -- load more //
class LoadMore {
    buttons;
    offsets;

    constructor() {
        this.buttons = document.querySelectorAll('.load_more');
        this.offsets = new Map();
        this.init();
    }

    init() {
        this.buttons.forEach((btn, index) => {
            this.offsets.set(btn, 1);
            btn.addEventListener('click', this.handleClick.bind(this), {once: false});
        });
    }

    async handleClick(event) {
        event.preventDefault();
        const btn = event.currentTarget;

        // Validate attributes
        const attributes = this.getButtonAttributes(btn);
        if (!this.validateAttributes(attributes)) {
            console.error('Missing required button attributes');
            return;
        }

        const {classModel, identify, destination, parentIdBox} = attributes;
        const parentList = document.querySelector(`#${parentIdBox}`);

        if (!parentList) {
            console.error(`Parent element #${parentIdBox} not found`);
            return;
        }

        try {
            const response = await this.fetchData(destination, this.offsets.get(btn), classModel, identify);
            this.handleResponse(response, parentList, btn);
        } catch (error) {
            console.error('Failed to load more content:', error);
            responseAlert('something goes wrong', 'error')
        }
    }

    getButtonAttributes(btn) {
        return {
            classModel: btn.dataset.bind,
            identify: btn.dataset.identify,
            destination: btn.dataset.destination,
            parentIdBox: btn.dataset.target
        };
    }

    validateAttributes(attributes) {
        return Object.values(attributes).every(value => value !== undefined && value !== null);
    }

    async fetchData(destination, offset, classModel, identify) {
        const url = new URL(destination);
        url.searchParams.append('offset', offset);
        url.searchParams.append('bind', classModel);
        url.searchParams.append('identify', identify);

        const response = await axios.get(url.toString());
        return response.data.data;
    }

    handleResponse(data, parentList, btn) {
        if (data?.length) {
            parentList.insertAdjacentHTML('beforeend', data);
            this.offsets.set(btn, this.offsets.get(btn) + 1);
        } else {
            btn.remove();
        }
    }
}

// END -- load more //


//  START -- gadget //
class GadgetLoader {
    #cache = new Map();
    #endpoint = '/ajax/client-submitting/gadget';
    #maxRetries = 2;

    constructor(config = {}) {
        this.gadgets = [];
        this.endpoint = config.endpoint || this.#endpoint;
        this.maxRetries = config.maxRetries || this.#maxRetries;
    }

    async init() {
        // Select custom gadget elements
        this.gadgets = document.querySelectorAll('gadget');
        if (!this.gadgets.length) return;

        // Create a document fragment to minimize DOM reflows
        const fragment = document.createDocumentFragment();

        // Batch prepare data for all gadgets
        const dataPromises = Array.from(this.gadgets).map(gadget =>
            this.#prepareData(gadget)
        );

        try {
            // Send batched requests
            const responses = await Promise.all(
                dataPromises.map(data => this.#sendWithRetry(data))
            );

            // Process responses and update DOM
            responses.forEach(({gadget, response}, index) => {
                if (response?.data?.data) {
                    this.#load(gadget, response.data.data, fragment);
                }
            });

            // Append all changes at once
            document.body.appendChild(fragment);
        } catch (error) {
            console.error('Failed to load gadgets:', error);
        }
    }

    #prepareData(gadget) {
        const attrs = Object.fromEntries(
            Array.from(gadget.attributes).map(attr => [attr.name, attr.value])
        );
        return {
            gadget,
            data: {
                attributes: attrs,
                innerContent: gadget.innerHTML
            }
        };
    }

    async #sendWithRetry(payload, attempt = 1) {
        try {
            // Check cache
            const cacheKey = JSON.stringify(payload.data);
            if (this.#cache.has(cacheKey)) {
                return {...payload, response: this.#cache.get(cacheKey)};
            }

            // Send request
            const response = await axios.post(this.endpoint, payload.data, {
                timeout: 5000
            });

            // Cache response
            this.#cache.set(cacheKey, response);
            return {...payload, response};
        } catch (error) {
            if (attempt < this.#maxRetries) {
                return this.#sendWithRetry(payload, attempt + 1);
            }
            console.warn(`Failed to fetch gadget data after ${attempt} attempts:`, error);
            return {...payload, response: null};
        }
    }

    #load(gadget, data, fragment) {
        try {
            // Create new element and set content
            const newElement = document.createElement('div');
            newElement.innerHTML = data; // Assuming data is HTML string

            // Replace gadget with new content
            const parent = gadget.parentNode;
            if (parent) {
                fragment.appendChild(newElement);
                parent.replaceChild(newElement, gadget);
            }
        } catch (error) {
            console.error('Failed to load gadget:', error);
        }
    }

    cleanup() {
        this.gadgets = [];
        this.#cache.clear();
    }
}

const loader = new GadgetLoader({endpoint: '/ajax/client-submitting/gadget', maxRetries: 3});
loader.init();
loader.cleanup();
//  END -- gadget //


// START -- demo form //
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
        this.selectedBox.innerHTML = this.softwareList.map(item => {
            console.log(item)
            return (
                `<div class="mx-1 text-xs inline-flex gap-1 items-center p-1 rounded-2xl bg-zinc-300 removeSoftwareBtnBox">${item}
                <button type="button" role="button" class="removeSoftwareBtn border-s border-zinc-600 text-red-600 px-1" data-target="${item}">X</button>
            </div>`

            );
        }).join('');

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

// END -- demo form //


// ------------------------------- start
document.addEventListener("DOMContentLoaded", function (event) {
    CommentReplyHandler.init();
    new LoadMore();
    new RecaptchaHandler();
    initForms();
    new SoftwareSelector('#form-demo-software', '#selected_software');
    iconSetter();
});
