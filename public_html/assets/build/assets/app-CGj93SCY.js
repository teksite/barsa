import{S as u}from"./sortable.esm-j3KvE6KT.js";function p(){document.getElementById("nestedMenus")&&(m(),b(),v())}function m(){document.querySelectorAll(".nested-sortable").forEach(t=>{new u(t,{group:"nested",animation:150,fallbackOnBody:!0,swapThreshold:.2,invertSwap:!0,handle:".handle",onEnd:f})})}function f(e){const t=e.item,o=t.parentNode.getAttribute("data-parent_id")||"",s=t.querySelector(".parent_id");s&&(s.value=o),a()}function a(){document.querySelectorAll(".menu_item").forEach((t,n)=>{const o=t.querySelector(".position-item");o&&(o.value=n)})}function b(){const e=document.getElementById("createForm");e.addEventListener("submit",t=>{t.preventDefault();const n=document.getElementById("nestedMenus"),o=`rand${Date.now()}`,s=document.querySelectorAll(".menu_item").length,i=e.querySelector("#newTitle"),l=e.querySelector("#newUrl"),d=i.value??"",c=l.value??"";n.insertAdjacentHTML("beforeend",h(o,s,d,c)),i.value="",l.value=""})}function v(){document.addEventListener("click",e=>{if(!e.target.classList.contains("delete-menu-item"))return;const t=e.target.getAttribute("data-for"),n=document.getElementById(`menu_item-${t}`);n&&g(n)})}function g(e){const t=e.parentNode,n=t.getAttribute("data-parent_id")||"",o=e.querySelector(".nested-sortable");o&&Array.from(o.children).forEach(s=>{const i=s.querySelector(".parent_id");i&&(i.value=n),t.insertBefore(s,e.nextSibling)}),e.remove(),a()}function h(e,t,n,o){return`
        <div x-data="{open:false}" class="item border border-slate-300 mb-3 rounded overflow-hidden menu_item" data-id="${e}" id="menu_item-${e}">
            <button type="button" class="w-full flex items-center gap-3 bg-white outline-none" :class="open ? 'rounded-t' : 'rounded'" @click="open=!open">
                <span class="handle self-stretch px-2 py-1 bg-gray-400 cursor-all-scroll">✢</span>
                <span class="text-sm">${n}</span>
                <svg x="0px" y="0px" width="9" height="9" viewBox="0 0 24 24" class="tkicon ease-in-out transition-all icon-accordion" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" :class="{'!-rotate-90':open}" data-icon="angle-left">
                    <path d="M17.8,0.5L6.2,12l11.5,11.5"></path>
                </svg>
            </button>
            <div x-show="open" x-transition class="bg-white p-3">
                <div class="visible_fields">
                    ${r(e,"title","title",n??"")}
                    ${r(e,"url","url",o,"ltr")}
                    ${r(e,"subtitle","subtitle","")}
                    ${r(e,"classes","classes","","ltr")}
                    <div class="grid gap-3 md:grid-cols-2 mb-3">
                        ${r(e,"preicon","pre icon","","ltr")}
                        ${r(e,"nexticon","next icon","","ltr")}
                    </div>
                    ${r(e,"image","image","","ltr")}
                    <button type="button" class="text-red-700 delete-menu-item my-3" id="delete-${e}" data-for="${e}">delete</button>
                </div>
                <div class="hidden hidden_fields">
                    <input type="hidden" name="items[${e}][parent_id]" value="" class="parent_id">
                    <input type="hidden" class="position-item" name="items[${e}][position]" value="${t}">
                </div>
            </div>
        </div>
    `}function r(e,t,n,o,s){return`
        <div class="mb-3">
            <label class="text-zinc-600 font-bold text-sm mb-1 block select-none" for="${t}-${e}">${n}</label>
            <input type="text" class="border border-zinc-300 px-3 py-1 rounded focus:outline-2 focus:outline-blue-600 bg-transparent w-full"
                   name="items[${e}][${t==="preicon"?"pre_icon":t==="nexticon"?"next_icon":t}]"
                   id="${t}-${e}" value="${o}" ${s?`dir="${s}"`:""}>
        </div>
    `}document.addEventListener("DOMContentLoaded",p);
