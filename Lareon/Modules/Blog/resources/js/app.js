import Sortable from 'sortablejs';
const el =document.querySelector('#pinnedBox')
new Sortable(el, {
    animation: 150,
    ghostClass: 'blue-background-class'
});
