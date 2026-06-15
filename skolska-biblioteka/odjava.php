<?php
require_once 'config.php';
Sesija::odjava();
header('Location: login.php');
exit;
