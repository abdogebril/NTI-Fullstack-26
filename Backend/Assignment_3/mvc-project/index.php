<?php

require_once __DIR__ . '/vendor/autoload.php';

use Abdullah\Mvc\Request;
use Abdullah\Mvc\App;

$request = new Request;
$app = new App($request);
