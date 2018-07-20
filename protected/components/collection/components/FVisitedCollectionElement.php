<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\components;

use argilla\collection\base\FCollectionElement;

class FVisitedCollectionElement extends FCollectionElement
{
  private $dateAdd;

  public function __construct($data, $compareByItemKeys = array(), $rootCollection = null)
  {
    $this->dateAdd = (isset($data['dateAdd']) ? $data['dateAdd'] : time());
    parent::__construct($data, $compareByItemKeys, $rootCollection);
  }

  public function jsonSerialize()
  {
    if( in_array($this->type, array(self::CUSTOM, self::COLLECTION)) )
    {
      $data = $this->getObject();
    }
    else
    {
      $data = array(
        'id' => $this->primaryKey,
        'type' => $this->type,
        'amount' => $this->amount,
        'dateAdd' => $this->dateAdd,
      );

      if( !is_null($this->items) )
        $data['items'] = $this->items;
    }

    return $data;
  }

  public function getDateAdd()
  {
    return $this->dateAdd;
  }
}