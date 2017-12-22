<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.ImportHelper');
Yii::import('frontend.extensions.argillaImport.components.base.CsvStreamIterator');

class PriceAndRemainderIteratorWithFixData extends PriceAndRemainderIterator
{
  protected $fixData;

  protected function init()
  {
    parent::init();

    $this->loadFixData();
  }

  public function afterFetchData()
  {
    parent::afterFetchData();

    $this->mergeRemainderWithFixData();
  }

  protected function mergeRemainderWithFixData()
  {
    $newRemainders = [];
    foreach($this->getKeys() as $productId)
    {
      if( isset($this->fixData[$productId]) )
        $newRemainders[$productId] = $this->fixData[$productId];
    }

    foreach($this->remainders as $productId => $remainder)
    {
      foreach($remainder as $warehouseId => $amount)
      {
        $newRemainders[$productId][$warehouseId] = $amount;
      }
    }

    $this->remainders = $newRemainders;
  }

  protected function loadFixData()
  {
    $this->fixData = [];

    $path = GlobalConfig::instance()->rootPath.'/f/remainders';

    $files = ImportHelper::getFiles($path);

    foreach($files as $file)
    {
      $iterator = new CsvStreamIterator($file);
      foreach($iterator as $rowIndex => $data)
      {
        if( $rowIndex == 0 )
          continue;

        list($siteId, $providerId) = $data;

        if( !$this->validProvider($providerId) )
          continue;

        $this->fixData[$siteId][$providerId] = "0";
      }
    }
  }

  protected function validProvider($providerId)
  {
    return isset($this->providers[$providerId]);
  }
}