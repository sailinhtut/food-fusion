<?php

require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../router.php';

Router::getInstance()->dispatch();
