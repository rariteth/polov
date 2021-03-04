<?php

namespace site\events;

use argilla\modules\productExportImport\repositories\OfferRepository;
use League\Event\AbstractListener;

class UpdateOffersPricesAfterImport extends AbstractListener
{
  public function handle(\League\Event\EventInterface $event, array $dataList = [], \argilla\modules\productExportImport\entity\RowsList $rowsList = null)
  {
    OfferRepository::getInstance()->updatePrices($dataList);
  }
}