<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import;

use Yii, ImportHelper;
Yii::import('share.helpers.ImportHelper');

class PrepareImport
{
  public function checkDir($path, $relativePath = true)
  {
    if( $relativePath )
      $path = ImportHelper::createAbsolutePath($path);

    if( !file_exists($path) )
    {
      throw new \RuntimeException('Ошибка, отсутствует обязательная директория '.$path);
    }
  }

  public function checkDirList($pathList, $relativePath = true)
  {
    foreach($pathList as $path)
    {
      $this->checkDir($path, $relativePath);
    }
  }

  public function backup($dir, $mask)
  {

  }
}