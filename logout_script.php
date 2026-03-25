<?php
require("includes/common.php");

$_SESSION = [];
session_destroy();
session_regenerate_id(true);

header("location: login.php");
exit;
