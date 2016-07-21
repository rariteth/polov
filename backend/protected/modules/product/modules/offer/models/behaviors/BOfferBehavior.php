<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Использование:
 * ...
 *  'offersBehavior' => array('class' => 'offer.models.behaviors.BOfferBehavior')
 * ...
 */
Yii::import('offer.models.*');
/**
 * Class BOfferBehavior
 * @property BOffer[] $offers
 */
class BOfferBehavior extends SActiveRecordBehavior
{
  public function init()
  {
    $this->owner->getMetaData()->addRelation('offers', array(
        BActiveRecord::HAS_MANY, 'BOffer', 'product_id')
    );
  }
}