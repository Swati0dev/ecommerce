<?php
// include/config.php

$env = parse_ini_file(__DIR__ . '/../.env');

if (!$env) {
    die('Environment file not found.');
}
