<?php
require("includes/common.php");
session_destroy();
header("location: admin_login.php");
