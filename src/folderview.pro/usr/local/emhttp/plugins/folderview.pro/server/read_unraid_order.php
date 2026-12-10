<?php
  require_once("/usr/local/emhttp/plugins/folderview.pro/server/lib.php");
  fv3_get_init();
  header('Content-Type: application/json');
  $type = fv3_validate_type($_GET['type'] ?? '');
  echo json_encode(readUnraidOrder($type));
?>