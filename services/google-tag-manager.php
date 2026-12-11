<!-- Google Tag Manager: consent is initialized before loading the container. -->
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}

    window.edxGoogleConsent = function (categories) {
        categories = categories || {};
        // The no-JavaScript iframe cannot apply granular Consent Mode settings.
        // Allow it only after explicit consent to all optional categories.
        var allowNoscript = categories.cmplz_statistics === true &&
            categories.cmplz_marketing === true && categories.cmplz_preferences === true;
        document.cookie = 'edx_gtm_noscript=' + (allowNoscript ? 'granted' : '') +
            '; Path=/; SameSite=Lax' + (allowNoscript ? '' : '; Max-Age=0') +
            (location.protocol === 'https:' ? '; Secure' : '');
        return {
            analytics_storage: categories.cmplz_statistics === true ? 'granted' : 'denied',
            ad_storage: categories.cmplz_marketing === true ? 'granted' : 'denied',
            ad_user_data: categories.cmplz_marketing === true ? 'granted' : 'denied',
            ad_personalization: categories.cmplz_marketing === true ? 'granted' : 'denied',
            personalization_storage: categories.cmplz_preferences === true ? 'granted' : 'denied',
            functionality_storage: 'granted',
            security_storage: 'granted'
        };
    };
    (function () {
        var categories = {};
        try {
            var saved = JSON.parse(localStorage.getItem('edx_original_consent'));
            if (saved && saved.categories) categories = saved.categories;
        } catch (error) {}
        gtag('consent', 'default', Object.assign(window.edxGoogleConsent(categories), { wait_for_update: 500 }));
        gtag('set', 'ads_data_redaction', true);
    })();
</script>
<?php include_once __DIR__ . '/blackbeast/dev-page-view.html'; ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PZ7W4K2V');</script>
<!-- End Google Tag Manager -->
