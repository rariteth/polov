<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvImageWriterConfig extends AbstractWriterConfig
{
  public function getUploadPath()
  {
    return GlobalConfig::instance()->rootPath.'/f/product/';
  }

  public function getPreviews()
  {
    return array(
      'origin' => array(4500, 4500),
      'big' => array(1000, 500),
      'pre' => array(300, 150),
      'small' => array(85, 45),
    );
  }
}