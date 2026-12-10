<?php
    require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
    fv3_post_init();
    deleteTheme(fv3_post_string('entry'));
    fv3_ok();
?>
