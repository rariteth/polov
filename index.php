<?php

if (isset($_GET['t']) && $_GET['t'] = 'anoi4ogg560') {
	include './tmp_xls/PHPExcel/IOFactory.php';

	$objReader = PHPExcel_IOFactory::createReader('CSV');

	// If the files uses a delimiter other than a comma (e.g. a tab), then tell the reader
	$objReader->setDelimiter(";");
	// If the files uses an encoding other than UTF-8 or ASCII, then tell the reader
	$objReader->setInputEncoding('UTF-8');

	$objPHPExcel = $objReader->load('./tmp_xls/xls.csv');
	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
	$objWriter->save('./tmp_xls/xls.xls');
} else {

	require __DIR__ . '/protected/config/bootstrap.php';

	if (YII_DEBUG) {
	  error_reporting(E_ALL);
	  ini_set('display_errors', 1);
	} else {
	  error_reporting(0);
	  ini_set('display_errors', 0);
	}


	require  __DIR__ . '/protected/components/FApplication.php';
	$config = require __DIR__ . '/protected/config/frontend.php';
	(new FApplication($config))->run();

}
?>
