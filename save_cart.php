<?php
require "includes/common.php";
$_SESSION['cart'] = json_decode(file_get_contents("php://input"), true);
