<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferAggregate extends AbstractAggregate
{
  public function prepareData(array $data)
  {
    foreach($data as $key => $offer)
    {
      if( isset($offer['offer_id']) )
        $data[$key]['sync_id'] = $offer['offer_id'];
    }

    return $data;
  }
}