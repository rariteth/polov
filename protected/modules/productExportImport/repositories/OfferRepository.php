<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\components\data\DataHelper;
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

  protected $dataHelper;

  public function __construct()
  {
    $this->dao = new \DaoOffer();
    $this->dataHelper = DataHelper::getInstance();
  }

  public function updatePrices(array $rowsArray)
  {
    $productIdList = array_map(function (array $colsArray) {
      /** @var Cell[] $colsArray */
      return $colsArray['id']->getFormattedValue();
    }, $rowsArray);

    $groupedOldOffersData = [];
    $offersData = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    array_walk($offersData, function ($array) use(&$groupedOldOffersData) {
      if(count($array) > 1)
        return;
      $item = reset($array);
      $groupedOldOffersData[$item['product_id']] = $item;
    });

    $updateData = [];
    array_walk($rowsArray, function (array $colsArray) use(&$updateData, $groupedOldOffersData) {
      /** @var Cell[] $colsArray */
        $productId = $colsArray['id']->getFormattedValue();
        if( !isset($groupedOldOffersData[$productId]) )
          return;

        $newData = $groupedOldOffersData[$productId];

        if( isset($colsArray['price_old']) )
          $newData['price_old'] = $colsArray['price_old']->getFormattedValue();
        if( isset($colsArray['price_raw']) )
          $newData['price_raw'] = $colsArray['price_raw']->getFormattedValue();

      $updateData[$productId] = $newData;
    }, $rowsArray);

    $updateData = $this->dataHelper->mergeOnlyNewData($updateData, $groupedOldOffersData, 'product_id');

    $this->update($updateData);
  }

  protected function update($data)
  {
    if( empty($data) )
      return;

    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($data);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}