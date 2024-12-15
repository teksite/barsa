 import TomSelect from "tom-select";
 import 'tom-select/dist/css/tom-select.css';
 import {debounce} from "./../../../../Main/resources/assets/js/utilities.js";

 // selecting relative courses and episodes
 if (document.querySelector('#relative_episodes')) {
     let relativeEpisodes = new TomSelect('#relative_episodes', {
         valueField: 'id',
         labelField: 'title',
         searchField: 'title',
         // fetch remote data with debounced load function
         load: debounce(function (query, callback) {
             let url = '/tkadmin/ajax/academy/episodes/get';
             fetch(url, {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                     'content-type': 'application/json'
                 },
                 body: JSON.stringify({ 'title': query })
             })
                 .then(response => response.json())
                 .then(json => {
                     callback(json.data);
                 }).catch(() => {
                 callback();
             });
         }, 300), // Add debounce delay (e.g., 300ms)
         // custom rendering functions for options and items
         render: {
             option: function (item, escape) {
                 return `<div class="py-2 flex">
 <div class="mb-1"><span class="p font-bold text-sm">${escape(item.title)}</span></div>
 </div>`;
             }
         },
     });
 }
 if (document.querySelector('#relative_courses')) {
     let relativeCourses = new TomSelect('#relative_courses', {
         valueField: 'id',
         labelField: 'title',
         searchField: 'title',
         // fetch remote data with debounced load function
         load: debounce(function (query, callback) {
             const url = '/tkadmin/ajax/academy/courses/get';
             fetch(url, {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                     'content-type': 'application/json'
                 },
                 body: JSON.stringify({ 'title': query })
             })
                 .then(response => response.json())
                 .then(json => {
                     callback(json.data);
                 }).catch(() => {
                 callback();
             });
         }, 300), // Add debounce delay (e.g., 300ms)
         // custom rendering functions for options and items
         render: {
             option: function (item, escape) {
                 return `<div class="py-2 flex">
 <div class="mb-1"><span class="p font-bold text-sm">${escape(item.title)}</span></div>
 </div>`;
             }
         },
     });
 }
 if (document.querySelector('#relative_groups')) {
     let relativeCGroups = new TomSelect('#relative_groups', {
         valueField: 'id',
         labelField: 'title',
         searchField: 'title',
         // fetch remote data with debounced load function
         load: debounce(function (query, callback) {
             const url = '/tkadmin/ajax/academy/groups/get';
             fetch(url, {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                     'content-type': 'application/json'
                 },
                 body: JSON.stringify({ 'title': query })
             })
                 .then(response => response.json())
                 .then(json => {
                     callback(json.data);
                 }).catch(() => {
                 callback();
             });
         }, 300), // Add debounce delay (e.g., 300ms)
         // custom rendering functions for options and items
         render: {
             option: function (item, escape) {
                 return `<div class="py-2 flex">
 <div class="mb-1"><span class="p font-bold text-sm">${escape(item.title)}</span></div>
 </div>`;
             }
         },
     });
 }
 //choose chapter and course in episode create/edit page
 if (document.querySelector('#course_id')) {

     let courseId = new TomSelect('#course_id', {
         plugins: ['dropdown_input'],

         valueField: 'id',
         labelField: 'title',
         searchField: 'title',

         // fetch remote data
         load: debounce(function (query, callback) {

             const url = '/tkadmin/ajax/academy/courses/get';
             fetch(url, {
                 method: 'POST',
                 headers: {
                     'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                     'content-type': 'application/json'
                 },
                 body: JSON.stringify({'title': query})
             })
                 .then(response => response.json())
                 .then(json => {
                     callback(json.data);
                 }).catch(() => {
                 callback();
             });

         }, 300),
         render: {
             option: function (item, escape) {
                 return `<div class="py-2 flex">
<div class="mb-1"><span class="p font-bold text-sm">${escape(item.title)}</span></div>
</div>`;
             }
         },
     });
     const CourseEl = document.querySelector('#course_id');
     const ChapterEl = document.querySelector('#chapter_id');
     if (CourseEl && ChapterEl) {
         CourseEl.addEventListener('change', e => {
             let course_id = CourseEl.value
             const url = '/tkadmin/ajax/academy/chapters/get';
             axios.post(url, {
                 'course_id': course_id,
             }, {
                 'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                 'content-type': 'application/json'
             })
                 .then(response => response.data.data)
                 .then(data => {
                     let options = '';
                     data.forEach(item => {
                         options += `<option value="${item.id}">${item.title}</option>`
                     });
                     console.log(options)
                     console.log(CourseEl)
                     ChapterEl.innerHTML = options
                 })
                 .catch(error => console.error(error));
         })
     }

 }


     // Video input and preview functionality
 const videoInputs = document.querySelectorAll('.video-input');
 const videoPreviews = document.querySelectorAll('.video-preview');
 if (videoInputs.length && videoPreviews.length) {
     videoInputs.forEach(inputVideo => {
         inputVideo.addEventListener('change', debounce(() => {
             const idPrev = inputVideo.getAttribute('data-for');
             const prevEl = document.querySelector(`#${idPrev}`);
             if (prevEl) {
                 prevEl.src = inputVideo.value;
             }
         }, 300)); // Add debounce to reduce unnecessary updates
     });
 }
