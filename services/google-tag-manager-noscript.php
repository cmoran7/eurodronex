<?php
// Never load the iframe without prior consent: localStorage is unavailable here.
if (($_COOKIE['edx_gtm_noscript'] ?? '') === 'granted'):
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZ7W4K2V"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>
