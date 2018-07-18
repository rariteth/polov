<?php

require __DIR__ . '/../protected/config/bootstrap.php';
require __DIR__ . '/protected/components/BApplication.php';
$config = require __DIR__ . '/protected/config/backend.php';
(new BApplication($config))->run();