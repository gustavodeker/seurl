<?php if (defined('ADSENSE_CLIENT') && ADSENSE_CLIENT !== '') { $__ads = htmlspecialchars(ADSENSE_CLIENT, ENT_QUOTES, 'UTF-8'); ?>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= $__ads ?>" crossorigin="anonymous"></script>
<?php } ?>