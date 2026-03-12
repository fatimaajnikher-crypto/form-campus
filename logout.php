<?php
session_start();
session_destroy();
header('Location: index_modern.php');
exit();
?>