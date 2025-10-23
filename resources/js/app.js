import './bootstrap';
import iconSetter from "../../Lareon/CMS/resources/js/icon.js";
import RecaptchaHandler from '../../Lareon/Modules/Captcha/resources/js/app.js'
import Swal from "sweetalert2";
// Global Data
const CURRENT_URL = window.location.href;
const CURRENT_PATH = window.location.pathname;
const baseUrl = `${window.location.protocol}//${window.location.host}`;
const loaderAnimation = `<svg class="animate-spin h-8 -8 text-blue-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="" cx="12" cy="12" r="10" stroke="#fff" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

// START -- offline - online status //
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

window.addEventListener('online', updateOnlineStatusToOnline);
window.addEventListener('offline', updateOnlineStatusToOffline);
// END -- offline - online status //



// START -- response alerts using Swal //
async function responseAlert(title, type, timer = 5000) {
    await Swal.fire({title, type, timer});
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

// START -- form //
const FormHandler = {
    // Constants
    MESSAGES: {
        success: 'با موفقیت انجام شد',
        validationError: 'موارد مورد نیاز را به درستی وارد کنید',
        serverError: 'در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید',
        successSchema: 'فرم با موفقیت ثبت شد'
    },

    // Initialize form handling
    init() {
        this.bindFormEvents();
    },

    // Bind events to all forms
    bindFormEvents() {
        const ajaxForms = document.querySelectorAll('.formMode');
        ajaxForms.forEach(form => {
            const handler = this.handleSubmit.bind(this);
            form.addEventListener('submit', handler);
            form._submitHandler = handler;
        });
    },

    // Clean up event listeners
    cleanup() {
        const ajaxForms = document.querySelectorAll('.formMode');
        ajaxForms.forEach(form => {
            if (form._submitHandler) {
                form.removeEventListener('submit', form._submitHandler);
                delete form._submitHandler;
            }
        });
    },

    // Handle form submission
    async handleSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;

        this.setButtonState(submitBtn, true, 'wait ...');
        const responseEl = this.createResponseElement(form);

        try {
            responseEl.textContent = 'please wait';
            await this.submitForm(form, responseEl);
            this.handleSuccess(form, responseEl);
        } catch (error) {
            this.handleError(form, responseEl, error);
        } finally {
            this.setButtonState(submitBtn, false, originalBtnText);
            const captchaImgEl = form.querySelector('.recaptcha-image');
            if (captchaImgEl) {
                captchaImgEl.src = await new RecaptchaHandler().fetchNewCaptcha();
            }
        }
    },

    // Modify URL with prefix
    modifyUrl(url, prefix = 'ajax') {
        const urlObj = new URL(url);
        urlObj.pathname = `/${prefix}${urlObj.pathname}`;
        return urlObj.toString();
    },

    // Submit form via AJAX
    async submitForm(form, responseEl) {
        const destination = this.modifyUrl(form.action);
        const formData = new FormData(form);
        const response = await axios.post(destination, formData);
        return response.data;
    },

    // Set button state
    setButtonState(button, isDisabled, text) {
        button.innerHTML = text;
        button.disabled = isDisabled;
        button.style.cursor = isDisabled ? 'wait' : '';
    },

    // Create or get response element
    createResponseElement(form) {
        let responseEl = form.querySelector('.form_responseEl');
        if (!responseEl) {
            responseEl = document.createElement('div');
            responseEl.classList.add('form_responseEl');
            form.appendChild(responseEl);
        }
        return responseEl;
    },

    // Handle successful submission
    handleSuccess(form, responseEl) {
        responseEl.innerHTML = '<span class="form-success">با موفقیت انجام شد</span>';

        this.showAlert('فرم با موفقیت ثبت شد', 'success');
        form.reset();
        const formBox = form.closest('.form-box');

        if (formBox) formBox.innerHTML = this.getSuccessSchema();

    },

    // Handle errors
    handleError(form, responseEl, error) {
        if (error.response?.status === 422) {
            const messages = error.response.data.messages;
            this.highlightInvalidFields(form, messages);
            this.displayValidationErrors(responseEl, messages);
            this.showAlert(this.MESSAGES.validationError, 'warning');
        } else {
            responseEl.innerHTML = '<span class="form-error">در فرآیند ثبت درخواست شما مشکلی به‌وجود آمده‌است، لطفا بعدا تلاش کنید</span>';
            this.showAlert(this.MESSAGES.serverError, 'error');
        }
    },

    // Highlight invalid fields
    highlightInvalidFields(form, messages) {
        form.querySelectorAll('.border-red-600').forEach(input =>
            input.classList.remove('input_validation-error')
        );

        Object.keys(messages).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) input.classList.add('input_validation-error');
        });
    },

    // Display validation errors
    displayValidationErrors(responseEl, messages) {
        const errorList = Object.entries(messages)
            .map(([_, message]) => `<li>${message}</li>`)
            .join('');
        responseEl.innerHTML = `<ul class="form-error-list">${errorList}</ul>`;
    },

    // Show alert (stub - implement based on your alert system)
    showAlert(message, type) {
        responseAlert(message, type);
    },

    // Get success schema HTML
    getSuccessSchema() {
        return `
            <div class="form-success-container">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="form-success-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="form-success-text">${this.MESSAGES.successSchema}</span>
            </div>`;
    }
};

// END -- form //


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
            responses.forEach(({ gadget, response }, index) => {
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
                return { ...payload, response: this.#cache.get(cacheKey) };
            }

            // Send request
            const response = await axios.post(this.endpoint, payload.data, {
                timeout: 5000
            });

            // Cache response
            this.#cache.set(cacheKey, response);
            return { ...payload, response };
        } catch (error) {
            if (attempt < this.#maxRetries) {
                return this.#sendWithRetry(payload, attempt + 1);
            }
            console.warn(`Failed to fetch gadget data after ${attempt} attempts:`, error);
            return { ...payload, response: null };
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
 const loader = new GadgetLoader({ endpoint: '/ajax/client-submitting/gadget', maxRetries: 3 });
 loader.init();
 loader.cleanup();
//  END -- gadget //

//  START -- filter tab (certification page) //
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

let filterDataEls = document.querySelectorAll('.filter-data'),
    filterItemEls = document.querySelectorAll('.filter-item');
if (filterDataEls.length && filterItemEls.length) {
    filterDataEls.forEach(filterDataEl => {
        filterDataEl.addEventListener('click', e => {
            e.preventDefault();

            filterDataEls.forEach(filterData => {
                filterData.classList.remove('active', 'bg-main_color_alt', 'text-zinc-50');

            });
            filterDataEl.classList.add('active', 'bg-main_color_alt', 'text-zinc-50');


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
//  end -- filter tab //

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
        this.selectedBox.innerHTML = this.softwareList.map(item =>{
            console.log(item)
            return(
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


// END -- post title loader //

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


// END -- post title loader //

// START -- Autoplay //
function autoplayingVideos() {
    const autoplayVideos = document.querySelectorAll('video[autoplay]');
    if (autoplayVideos.length) {
        autoplayVideos.forEach(video => video.play());
    }
}
// END -- Autoplay //

// ------------------------------- start
document.addEventListener("DOMContentLoaded", function (event) {
    CommentReplyHandler.init();
    FormHandler.init();
    new LoadMore();
    new RecaptchaHandler();
    new SoftwareSelector('#form-demo-software', '#selected_software');
    updateOnlineStatusToOnline();
    iconSetter();
});
