<?php
    require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
    $baseDir = realpath('/boot/config/plugins/folderview.pro/scripts');
    $scripts = dirToArrayOfFiles(pathToMultiDimArray('/boot/config/plugins/folderview.pro/scripts'), "/\..*{$type}.*\.js$/", "/.*\.disabled$/i");
    foreach ($scripts as $script) {
        $resolved = realpath($script['path']);
        if ($resolved === false || $baseDir === false || strpos($resolved, $baseDir . '/') !== 0) { continue; }
        echo "<script src=\"";
        autov($resolved);
        echo "\"></script>";
    }
?>
