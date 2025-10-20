
<x-client-layout :seo="$seo">
@push('headerScripts')
        <link rel='stylesheet' id='uikit-rtl-style-css' href='/assets/old/uikit-rtl.min.css' type='text/css' media='all' />
        <link rel='stylesheet' id='icofont-css' href='/assets/old/icofont/icofont.min.css' type='text/css' media='all' />
        <link rel='stylesheet' id='theme-style-css' href='/assets/old/theme.css' type='text/css' media='all' />
        <link rel='stylesheet' id='custom-style-css' href='/assets/old/custom.css' type='text/css' media='all' />
        <link rel='stylesheet' id='theme-pc-style-css' href='/assets/old/theme-pc.css' type='text/css' media='all' />
@endpush
@push('footerScripts')
        <script type="text/javascript" src="/assets/old/jquery.min.js"></script>
        <script type="text/javascript" src="/assets/old/uikit.min.js" id="uikit-script-js"></script>
        <script type="text/javascript" src="/assets/old/uikit-icons.min.js" id="uikit-icons-script-js"></script>
        <script type="text/javascript" src="/assets/old/theme.js" id="theme-script-js"></script>
        <script type="text/javascript" src="/assets/old/script-desktop.js" id="theme-script-desk-js"></script>
        <script type="text/javascript" src="/assets/old/custom.js" id="custom-script-js"></script>
@endpush
    {!! $software->body !!}
</x-client-layout>
