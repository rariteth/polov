<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\components;

use argilla\collection\base\FCollectionElement;
use \CActiveRecord, \CModel, \ErrorSessionException;
use \CHttpException, \Utils, \Arr;

class FVisitedCollection extends FCollection
{
  public $maxElementAmount = 30;

  public $sort = 'DESC';

  public function add($data, $restore = false)
  {
    if( !$this->isInCollection($data) )
    {
      if( $this->count() >= $this->maxElementAmount )
      {
        $element = reset($this->collectionTree);
        $this->remove($element->index);
      }
      $this->addInner($data);
      $this->update(false);
    }
  }

    public function getIds($allowedClass = 'Product')
    {
        $arr = $this->toArray();

        $allowedClass = mb_strtolower($allowedClass);
        $arr = array_filter($arr, function ($item) use ($allowedClass)
        {
            return mb_strtolower($item['type']) === $allowedClass;
        });

        $this->sort = mb_strtoupper($this->sort);

        uasort($arr, function ($a, $b)
        {
            return ('DESC' === $this->sort) ? $b['dateAdd'] - $a['dateAdd'] : $a['dateAdd'] - $b['dateAdd'];
        });

        $ids = Arr::getColumn($arr, 'id');

        return $ids;
    }

  public function addInner($data)
  {
    if( empty($data) )
    {
      throw new CHttpException(500, 'Ошибка! Невозможно добавить пустой элемент в коллекцию.');
    }

    if( is_object($data) )
    {
      if( $data instanceof CModel && is_a($data->asa('collectionElement'), 'FCollectionElementBehavior') )
      {
        $data = $data->toArray();
      }
      else
      {
        throw new ErrorSessionException(500, 'Ошибка! Невозможно добавить элемент '.get_class($data).' в коллекцию.');
      }
    }

    $object = new FVisitedCollectionElement($data, $this->compareByItemKeys, $this->rootCollection);

    if( !$object->validate() )
      throw new ErrorSessionException(500, 'Ошибка валидации элемента type='.$object->type.' '.'id='.$object->primaryKey);

    return $this->attach($object);
  }

  public function getDateAdd($data)
  {
    $index = $this->getIndex($data);
    if (!is_null($index) && $this->collectionList[$index] instanceof FVisitedCollectionElement)
    {
      /**
       * @var FVisitedCollectionElement $element
       */
      return $this->collectionList[$index]->getDateAdd();
    }
    return null;
  }
}