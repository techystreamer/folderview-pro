<?php
    require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
    fv3_get_init();
    header('Content-Type: application/json');
    echo json_encode(readOrganizerRegistry());
?>
