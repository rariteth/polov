<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения:
 * return ['FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'];
 */

/**
 * Class FilterListBehavior
 */
class FilterListBehavior extends SActiveRecordBehavior
{
  public function afterSave($event)
  {
    $filterManager = new BFilterManager();
    $filterManager->doAssociationBySourceModel($event->sender, 'BProduct');
    $filterManager->doAssociationBySourceModel($event->sender, 'BProductReverse');
  }

  public function afterDelete($event)
  {
    $filterManager = new BFilterManager();
    $filterManager->clearBySourceModel($event->sender);
  }
}