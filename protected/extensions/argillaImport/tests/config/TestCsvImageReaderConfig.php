<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.reader.config.*');

class TestCsvImageReaderConfig extends AbstractReaderConfig
{
  protected $importDirectory = 'protected/extensions/argillaImport/tests/files/csv_image_import';

  protected $headerRowIndex = 1;

  protected $skipTopRowAmount = 1;

  protected $csvDelimiter = ';';
}