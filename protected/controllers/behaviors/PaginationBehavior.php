<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример подключения
 * 'paginationBehavior' => array(
 *   'class' => 'PaginationBehavior',
 *   'pageSizeRange' => [24, 48, 96, PaginationBehavior::IAS => ['label' => 'Все', 'size' => 96]],
 *'   defaultIndex' => 0
 * ),
 */
/**
 * Class PaginationBehavior
 * @property FController $owner
 */
class PaginationBehavior extends SBehavior
{
  const ALL = 'all';

  /**
   * INFINITE AJAX SCROLL
   */
  const IAS = 'ias';

  public $pageSizeRange;

  public $defaultIndex = 0;

  public function init()
  {
    $this->setPagination();
    $this->owner->pageSize = $this->getCurrentPageSize();
  }

  public function getPageSizeList()
  {
    return array_map(function($value){
      return isset($value['label']) ? $value['label'] : $value;
    }, $this->pageSizeRange);
  }

  public function getCurrentPageSize()
  {
    $index = $this->getCurrentPageSizeIndex();

    if( isset($this->pageSizeRange[$index]['size']) )
      $pageSize = $this->pageSizeRange[$index]['size'];
    else if(isset( $this->pageSizeRange[$index]))
      $pageSize = $this->pageSizeRange[$index];
    else
      $pageSize = Arr::reset($this->pageSizeRange);

    return $pageSize;
  }

  public function getCurrentPageSizeIndex()
  {
    $index = Yii::app()->session->get($this->getKey());

    if( is_null($index) )
      $index = $this->defaultIndex;

    return $index;
  }

  /**
   * @return bool если выбран infinite ajax scroll
   */
  public function isIas()
  {
    return $this->getCurrentPageSizeIndex() === static::IAS;
  }

  protected function setPagination()
  {
    if( !Yii::app()->request->getPost('actionPagination') )
      return;

    Yii::app()->session[$this->getKey()] = Yii::app()->request->getPost('pageSize');
  }

  protected function getKey()
  {
    return implode('#', [$this->owner->id, 'pagination']);
  }
}