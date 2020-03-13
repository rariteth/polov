<?php

namespace argilla\modules\remainder\components;

use argilla\collection\components\FCollection;

class SelectedPickpointStorage
{
  private $collection;

  private $sessionKey;

  public function __construct(FCollection $collection)
  {
    $this->collection = $collection;
    $this->sessionKey = $this->collection->keyCollection.'_pickpoint';
  }

  public function getPickpointId(): ?string
  {
    if( !$this->collection->isEmpty() )
    {
      $id = $this->getFromSession();

      if( !$id )
        $id = $this->getByCollection();
    }
    else
    {
      $id = null;
    }

    $this->setPickpointId($id);

    return $id;
  }

  public function setPickpointId(?string $id): ?string
  {
    return \Yii::app()->session[$this->sessionKey] = $id;
  }


  public function getFromSession(): ?string
  {
    return \Yii::app()->session[$this->sessionKey];
  }

  private function getByCollection(): ?string
  {
    foreach($this->collection as $item)
    {
      if( $item instanceof \ProductOffer )
      {
        $pickpoint = $item->getCollectionItems('pickpoint');

        return $pickpoint;
      }
    }

    return null;
  }
}