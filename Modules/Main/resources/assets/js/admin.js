import './main-bootstrap.js'
import Swal from "sweetalert2";
import TomSelect from "tom-select";
import 'tom-select/dist/css/tom-select.css';
import iconList from "./icon.js";




//     Slug maker and Changer     //
function ChangeToSlug(string, separator) {
    let delimter = separator || '-';
    let slug;

    slug = string;
    slug = slug.replace(/[A-Z]/gi, word => {
        let upperCaseWord = word.toUpperCase();
        if (upperCaseWord === word) {
            return '-' + word.toLowerCase()
        } else {
            return word;
        }
    });
    slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, 'a');
    slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, 'e');
    slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, 'i');
    slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, 'o');
    slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, 'u');
    slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, 'y');
    slug = slug.replace(/đ/gi, 'd');

    slug = slug.replace(/\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|'|\"|\:|\;/gi, '');
    slug = slug.replace(/ /gi, delimter);

    slug = slug.replace(/\-\-\-\-\-/gi, delimter);
    slug = slug.replace(/\-\-\-\-/gi, delimter);
    slug = slug.replace(/\-\-\-/gi, delimter);
    slug = slug.replace(/\-\-/gi, delimter);
    slug = '@' + slug + '@';
    slug = slug.replace(/\@\-|\-\@|\@/gi, '');
    return slug;
}

//     Change slug in editor     //
let slugEl = document.querySelectorAll('input[name = "slug"]');
if (slugEl.length > 0) {
    slugEl.forEach(item => {
        item.addEventListener('focusout', () => {
            item.value = ChangeToSlug(item.value);
        })
    });
}


//     DELETE BUTTON CONFIRMATION     //
let deleteItemBtnEls = document.querySelectorAll('.delete-item-btn');
if (deleteItemBtnEls.length) {
    deleteItemBtnEls.forEach(deleteItemBtnEl => {
        deleteItemBtnEl.addEventListener('click', event => {
            event.preventDefault();

            let targetId = deleteItemBtnEl.getAttribute('target')
            let target = document.getElementById(targetId);
            let targetLi = target.closest('tr') ?? target.closest('li') ?? target;
            if(!!targetLi){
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
                    if(!!targetLi){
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
            if(!!target){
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
                    if(!!target){
                        target.removeAttribute('style');
                    }
                }
            })

        })
    })
}



//     Icons Page     //
let IconListEl = document.querySelector('#iconList')
if (!!IconListEl) {

    for (const [key, value] of Object.entries(iconList).sort()) {
        let newIconItem = document.createElement('section');
        newIconItem.classList.add('rounded-lg', 'border', 'border-slate-200' ,  'bg-white' ,'dark:bg-slate-800' ,'box-item');

        let iconEl= `<i class="tkicon ${key} fill-none stroke-gray-700 dark:stroke-gray-200"></i>`;
        console.log(key)
        newIconItem.innerHTML =
            `<div class="flex flex-col justify-between items-center gap-3 p-3">
${iconEl}
<button role="button" class="rounded border border-slate-200 px-3 py-1 text-gray-700 dark:text-gray-200">
${key}
</button>
</div>`
        IconListEl.insertAdjacentElement('beforeend', newIconItem)
    }

}


//     Related Users     //
if(document.querySelectorAll('.related_user').length){
    new TomSelect('.related_user', {
        valueField: 'id',
        labelField: 'name',
        searchField: 'name',
        // fetch remote data
        load: function (query, callback) {

            let url = '/tkadmin/ajax/users/get';
            fetch(url, {
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                    'content-type': 'application/json'
                },
                body: JSON.stringify({'title': query})
            })
                .then(response => response.json())
                .then(json => {
                    console.log(json.data)
                    callback(json.data);
                }).catch(() => {
                callback();
            });

        },
        // custom rendering functions for options and items
        render: {
            option: function (item, escape) {
                console.log(item, escape);
                return `<div class="py-2 flex">
                    	  <div class="mb-1">
                    		<span class="h5">
             					${escape(item.name)}
                    		</span>
                    	  </div>
                    	</div>`;
            }
        },
    });

}


//     GENERAL SELECT BOX     //
if(document.querySelectorAll('.select-box').length) {
    document.querySelectorAll('.select-box').forEach(el=> {
        let createAttr = el.getAttribute('creation');
        let create=false;
        if(!!createAttr && createAttr==='true'){
            create=true;
        }
        let settings = {
            create: create,
            sortField: {
                field: "text",
                direction: "asc"
            }
        };
        new TomSelect(el, settings);
    });
}



//     SEO PAGE SETTING     //
let SeoTypeSelector = document.getElementById('seo_type');
const SchemaDetailsSec = document.getElementById('schemaDetails');
if (!!SeoTypeSelector) {
    let seoType = SeoTypeSelector.value;
    let seoNameSpace = document.getElementById('instance') ? document.getElementById('instance').value : null;
    let seoNameSpaceId = document.getElementById('instanceId') ? document.getElementById('instanceId').value : null;
    getSchema(seoType, seoNameSpace, seoNameSpaceId)

    SeoTypeSelector.addEventListener('change', () => {
        SchemaDetailsSec.innerHTML = '';
        seoType = SeoTypeSelector.value;
        getSchema(seoType, seoNameSpace, seoNameSpaceId)
    });
}

function getSchema(seoType = 'WebPage', instance = null, id = null) {
    let waitEl = document.getElementById('waitEl');
    try {
        waitEl.innerText = 'loading ...'
        axios.post('/tkadmin/ajax/seo/types', {
                'seoType': seoType,
                'instance': instance,
                'id': id,
            },
            {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'content-type': 'text/json',
                }
            }
        )
            .then(function (response) {
                SchemaDetailsSec.innerHTML = response.data.data
            })
            .catch(function (res) {
                console.error(res)
            }).finally(() => {
            waitEl.innerText = '';
        });
    } catch (e) {
        console.error(e);
    }
}

let metaTitleIndicator =document.getElementById('metaTitleIndicator'),
    seoTitle =document.getElementById('seoTitle');
if(metaTitleIndicator && seoTitle){
    let minLength = 50;
    let MaxLength = 60;
    let titleLength = seoTitle.value.length;

    metaTitleIndicator.innerText = titleLength + "/(50-60)"

    seoTitle.addEventListener('input',e=>{
        titleLength = seoTitle.value.length;
        metaTitleIndicator.innerText = titleLength + "/(50-60)"

        if(titleLength < minLength){
            metaTitleIndicator.classList.add('bg-gray-700')
            metaTitleIndicator.classList.remove('bg-red-700' ,'bg-green-700')
        }else if(titleLength > MaxLength){
            metaTitleIndicator.classList.add('bg-red-700')
            metaTitleIndicator.classList.remove('bg-gray-700' ,'bg-green-700')
        }else {
            metaTitleIndicator.classList.add('bg-green-700')
            metaTitleIndicator.classList.remove('bg-gray-700' ,'bg-red-700')
        }
    })
}


let metaDescriptionIndicator =document.getElementById('metaDescriptionIndicator'),
    seoDescription =document.getElementById('seoDescription');
if(metaDescriptionIndicator && seoDescription){
    let minLength = 150;
    let MaxLength = 160;
    let titleLength = seoDescription.value.length;
    metaDescriptionIndicator.innerText = titleLength + "/(150-160)"


    seoDescription.addEventListener('input',e=>{

        titleLength = seoDescription.value.length;

        metaDescriptionIndicator.innerText = titleLength + "/(150-160)"

        if(titleLength < minLength){
            metaDescriptionIndicator.classList.add('bg-gray-700')
            metaDescriptionIndicator.classList.remove('bg-red-700' ,'bg-green-700')
        }else if(titleLength > MaxLength){
            metaDescriptionIndicator.classList.add('bg-red-700')
            metaDescriptionIndicator.classList.remove('bg-gray-700' ,'bg-green-700')
        }else {
            metaDescriptionIndicator.classList.add('bg-green-700')
            metaDescriptionIndicator.classList.remove('bg-gray-700' ,'bg-red-700')
        }
    })
}

