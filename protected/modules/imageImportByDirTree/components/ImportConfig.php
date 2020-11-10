<?php
namespace argilla\modules\imageImportByDirTree\components;

class ImportConfig
{
  public $dirForScan = 'f/src/result';

  public $typeFirstImage = 'main';

  public $typeOtherImage = 'gallery';

  /**
   * @var bool Возвратить полный или относительный путь к файлам
   */
  public $returnRelativeFilePath = true;

  public function getPathForScan()
  {
    return \GlobalConfig::instance()->rootPath.'/'.trim($this->dirForScan, '/');
  }
}