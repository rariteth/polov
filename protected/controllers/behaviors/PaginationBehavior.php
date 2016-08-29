<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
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

    if( is_null($index) )
      return $this->owner->getSettings('product_page_size', $this->owner->pageSize);

    return isset($this->pageSizeRange[$index]['size']) ? $this->pageSizeRange[$index]['size'] : $this->pageSizeRange[$index];
  }

  public function getCurrentPageSizeIndex()
  {
    return Yii::app()->session->get($this->getKey());
  }

  /**
   * @return bool если выбран infinite ajax scroll
   */
  public function isIas()
  {
    return $this->getCurrentPageSizeIndex() == self::IAS;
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