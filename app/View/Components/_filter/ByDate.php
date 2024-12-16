<?php

use ilhamrhmtkbr\App\Helper\StringHelper;
?>
<input
    type="text"
    name="<?= $listParam ?>"
    placeholder="<?= StringHelper::toCapitalize($listParam) ?>"
    onfocus="this.type='date'; this.click();"
    onblur="if(!this.value) this.type='text';"
    onchange="
        const url = new window.URL(window.location.href); 
        url.searchParams.set('<?= $listParam ?>', this.value); 
        window.history.pushState({}, '', url);"
    value="<?= $_GET[$listParam] ?? '' ?>" />