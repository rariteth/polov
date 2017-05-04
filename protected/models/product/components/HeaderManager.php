<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class HeaderManager
{
  /**
   * @var Filter
   */
  protected $filter;

  protected $header = [];

  public function setModels($models)
  {
    $this->header = [];

    foreach(array_reverse($models) as $key => $model)
    {
      $this->header[] = $key == 0 ? $model->name : mb_strtolower($model->name);
    }

    Yii::app()->meta->addModels($models);
  }

  public function setFilter($filter)
  {
    $this->filter = $filter;
  }

  public function createHeader()
  {
    $header = $this->header;

    foreach($this->filter->getSelectedItems() as $item)
    {
      if( $item instanceof FilterElementItemSelected )
        continue;

      $header[$item->getParent()->label] = mb_strtolower($item->getLabel());
      Yii::app()->meta->registerClip($item->getParent()->label, mb_strtolower($item->getLabel()));
    }

    return implode(' ', $header);
  }
}