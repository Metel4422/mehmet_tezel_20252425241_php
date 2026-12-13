<?php
require 'functions.php';

$_SESSION = [];
session_destroy();

header('Location: giris.php?cikis=1');
exit;
