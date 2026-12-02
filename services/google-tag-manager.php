<!-- Google Tag Manager: consent is initialized before loading the container. -->
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}

    window.edxGoogleConsent = function (categories) {
        categories = categories || {};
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
        gtag('consent', 'default', window.edxGoogleConsent(categories));
    })();
    gtag('js', new Date());
</script>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PZ7W4K2V"></script>
