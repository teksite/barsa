<div class="bg-slate-700 px-3 py-3" id="site-copyright" x-data="{ persianYear: new Date().toLocaleDateString('fa-IR', { year: 'numeric' }) }">
    <p class="text-center text-sm text-white mb-0">
        {{__('all rights of this site is reserved by :name',['name'=>config('app.name')])}}
        <span>1384 -  <span x-text="persianYear"></span></span>
    </p>
</div>
