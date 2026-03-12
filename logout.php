<?php
session_start();
session_destroy();
header("Location: /okr-systems/index.php");
exit();