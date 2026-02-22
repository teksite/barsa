// START -- offline - online status //

import ScrollReveal from "scrollreveal";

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


// START -- Autoplay //
function autoplayingVideos() {
    const autoplayVideos = document.querySelectorAll('video[autoplay]');
    if (!autoplayVideos.length) return;
    autoplayVideos.forEach(video => {
        if (video.muted) {
            video.play().catch(err => {
                console.warn('Muted autoplay failed:', err);
            });
        }
    });

    const videosWithSound = Array.from(autoplayVideos).filter(video => !video.muted);
    videosWithSound.length
    if (!videosWithSound.length) return;
        const playOnInteraction = () => {
            videosWithSound.forEach(video => {
                video.play().catch(err => {
                    console.warn('Play after interaction failed:', err);
                });
            });
            document.removeEventListener('click', playOnInteraction);
            document.removeEventListener('keydown', playOnInteraction);
        };
        document.addEventListener('click', playOnInteraction);
        document.addEventListener('keydown', playOnInteraction);

}

//  Autoplay //

// -------- Start Counter --------- //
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


// Start -- post title loader //
function makeTitleNav() {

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
}

// End -- post title loader //

//  START -- filter tab (certification page) //
function SampleFilter() {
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
}

//  end -- filter tab //


//  START -- type effect //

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

//  end -- type effect //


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


// Form - required marker *
function markRequiredLabels() {
    const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');

    requiredFields.forEach(field => {
        let label = null;

        if (field.id) {
            label = document.querySelector(`label[for="${field.id}"]`);
        }

        if (!label) {
            label = field.closest('.form-group, .form-item')?.querySelector('label');
        }

        if (label) {
            label.classList.add('required');
        }
    });
}


// Form success
const handleSuccessFormRegistration = function (event) {

    const form = event.detail.form;

    if (form.hasAttribute('data-for')) {
        const boxData = document.getElementById(form.getAttribute('data-for'));
        const softwareSelectionBox = document.getElementById('selected_software');
        if (softwareSelectionBox){
            softwareSelectionBox.innerContent = '';
        }
        if (boxData) {
            const base64Encoded = boxData.getAttribute('data-target');
            if (base64Encoded) {
                const fileURL = atob(base64Encoded);
                boxData.innerHTML = `
                    <a class="primary-solid text-center block w-full mt-6"
                       download
                       href="${fileURL}">دانلود فایل</a>
                `;
            }
        }
    }
};
window.addEventListener("SuccessFormRegistration", handleSuccessFormRegistration);


// ScrollReveal
function initScrollReveal() {
    const sr = ScrollReveal(); // بدون پیش‌فرض

    // همه المان‌های data-sr
    document.querySelectorAll('[data-sr]').forEach(el => {
        const config = {
            mobile: false,
            desktop: true
        };

        Array.from(el.attributes).forEach(attr => {
            if (attr.name.startsWith('data-sr-') && attr.name !== 'data-sr') {
                const key = attr.name.replace('data-sr-', '').replace(/-([a-z])/g, (_, char) => char.toUpperCase());

                config[key] = isNaN(attr.value) ? attr.value : Number(attr.value);
            }
        });
        sr.reveal(el, config);
    });
}


document.addEventListener("DOMContentLoaded", function (event) {
    updateOnlineStatusToOnline();
    Counter.initialize();
    makeTitleNav();
    SampleFilter();
    if (document.querySelector('.video-js')) {
        import('./academy').then(({default: VideoPlayerManager}) => {
            new VideoPlayerManager();
        });
    }
    typedTextEls.forEach(el => new TypedText(el));
    new SoftwareSelector('#form-demo-software', '#selected_software');
    markRequiredLabels();
    autoplayingVideos();
    initScrollReveal();

});
