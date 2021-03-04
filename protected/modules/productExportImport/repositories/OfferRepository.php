<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\entity\Cell;
use Arr;
use ManyRecordInserter;

/**
 * Class OfferRepository
 * @method static self getInstance()
 */
class OfferRepository
{
  use Singleton;

  protected $dao;
  /**
   * OfferRepository constructor.
   */
  public function __construct()
  {
    $this->dao = new \DaoOffer();
  }

  public function updatePrices(array $rowsArray)
  {
    $productIdList = array_map(function (array $colsArray) {
      /** @var Cell[] $colsArray */
      return $colsArray['id']->getFormattedValue();
    }, $rowsArray);

    $updateData = [];
    $offersData = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    array_walk($offersData, function ($array) use(&$updateData) {
      if(count($array) > 1)
        return;
      $item = reset($array);
      $updateData[$item['product_id']] = $item;
    });

    array_walk($rowsArray, function (array $colsArray) use(&$updateData) {
      /** @var Cell[] $colsArray */
        $productId = $colsArray['id']->getFormattedValue();
        if( !isset($updateData[$productId]) )
          return;
        if( isset($colsArray['price_old']) )
          $updateData[$productId]['price_old'] = $colsArray['price_old']->getFormattedValue();
        if( isset($colsArray['price_raw']) )
          $updateData[$productId]['price_raw'] = $colsArray['price_raw']->getFormattedValue();

      //to-do: пропускать записи в которых небыло изменений

    }, $rowsArray);

    $this->update($updateData);
  }

  protected function update($data)
  {
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($data);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}