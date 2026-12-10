<?php
    require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
    $baseDir = realpath('/boot/config/plugins/folderview.pro/styles');
    $styles = dirToArrayOfFiles(pathToMultiDimArray('/boot/config/plugins/folderview.pro/styles'), "/\..*{$type}.*\.css$/", "/.*\.disabled$/i");
    foreach ($styles as $style) {
        $resolved = realpath($style['path']);
        if ($resolved === false || $baseDir === false || strpos($resolved, $baseDir . '/') !== 0) { continue; }
        echo "<link rel=\"stylesheet\" href=\"";
        autov($resolved);
        echo  "\">";
    }
?>
