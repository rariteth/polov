<?php
// Пример работы с классом SxGeo v2.2
//header('Content-type: text/plain; charset=utf8');

include_once __DIR__ . '/SxGeo.php';

$SxGeo = new SxGeo(__DIR__ . '/SxGeoCity.dat', SXGEO_BATCH | SXGEO_MEMORY); 

$realip = (!empty($_GET['realip']) ? $_GET['realip'] : (!empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']));

$info = $SxGeo->get($realip);

echo json_encode($info);
