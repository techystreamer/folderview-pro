<?php
    require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
    fv3_post_init();
    $type = fv3_validate_type($_POST['type'] ?? '');
    updateFolderIds($type, fv3_post_string('data', '{}'));
    fv3_ok();
?>
