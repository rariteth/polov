<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.*');
Yii::import('frontend.share.components.productUpdate.*');
Yii::import('frontend.share.components.dao.*');
class ConcatOfferGuidCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $timerId = 'ProductDataUpdate';
    $this->logger->startTimer($timerId);

    $daoOffer = new DaoOffer();

    $productSqlIterator = new ProductSqlIterator(new CDbCriteria());
    $productSqlIterator->attachEventHandler('onFetchData', function (CEvent $e) use ($daoOffer)  {
      /**
       * @var ProductSqlIterator $iterator
       */
      $iterator = $e->sender;
      $offers = Arr::indexBy($daoOffer->getOffersByAttributes(['product_id' => $e->params['keys']]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
      foreach($iterator->getDataProvider()->getData() as $product)
      {
        if( !isset($offers[$product['id']]) )
          continue;

        foreach($offers[$product['id']] as $offer)
        {
          if( strpos($offer['sync_id'], '#') !== false )
            continue;

          $newSyncId = implode('#', [$product['sync_id'], $offer['sync_id']]);
          $daoOffer->updateOffer(['sync_id' => $newSyncId], $offer['id']);
        }
      }
    });

    $productSqlIterator->run();

    $this->logger->log($this->logger->finishTimer($timerId), true, true);
  }
}