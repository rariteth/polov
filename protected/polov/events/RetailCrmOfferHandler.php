<?php
namespace site\polov\events;

use League\Event\AbstractListener;
use League\Event\EventInterface;

class RetailCrmOfferHandler extends AbstractListener
{
  public function handle(EventInterface $event, \ArrayObject $retailOffer = null, $product = null, $offer = null)
  {
    RetailCrmFillParams::getInstance()->fill($retailOffer, $product);
  }

}