<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения:
 * 'productSortingBehavior' => [
 *    'class' => 'ProductSortingBehavior',
 *    'defaultSorting' => 'default'
 * ]
 */

/**
 * Class ProductSortingBehavior
 * @property ProductController $owner
 * @property string $sorting
 * @property string $pageSizeRange
 */
class ProductSortingBehavior extends SBehavior
{
  public $defaultSorting = 'default';

  public function init()
  {
    $this->setSorting();
  }

  /**
   * @return array|string
   */
  public function getSorting()
  {
    return Yii::app()->session->get($this->getKey(), $this->defaultSorting);
  }

  protected function setSorting()
  {
    if( !Yii::app()->request->getPost('actionSort') )
      return;

    Yii::app()->session[$this->getKey()] = Yii::app()->request->getPost('sorting', $this->defaultSorting);
  }

  protected function getKey()
  {
    return implode('#', [$this->owner->id, 'sorting']);
  }
}