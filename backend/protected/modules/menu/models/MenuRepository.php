<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class MenuRepository
{
  private $builder;

  public function __construct()
  {
    $this->builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
  }

  public function getMenuData($pkList = [])
  {
    $criteria = new CDbCriteria();

    if( !empty($pkList) )
      $criteria->addInCondition('id', $pkList);

    $command = $this->builder->createFindCommand('{{menu}}', $criteria);

    return Arr::indexBy($command->queryAll(), 'id');
  }

  public function getMenuItemData()
  {
    $command = $this->builder->createFindCommand('{{menu_item}}', new CDbCriteria());

    return Arr::indexBy($command->queryAll(), 'id');
  }

  public function getMenuCustomItem($pkList = [])
  {
    $criteria = new CDbCriteria();

    if( !empty($pkList) )
      $criteria->addInCondition('id', $pkList);

    $command = $this->builder->createFindCommand('{{menu_custom_item}}', $criteria);

    return Arr::indexBy($command->queryAll(), 'id');
  }

  public function getMenuCustomItemData()
  {
    $command = $this->builder->createFindCommand('{{menu_custom_item_data}}', new CDbCriteria());

    return Arr::indexBy($command->queryAll(), 'id');
  }

  public function getMenuByModel($model, $pkList = [])
  {
    $model = new $model;
    $table = $model->tableName();

    $criteria = new CDbCriteria();

    if( !empty($pkList) )
      $criteria->addInCondition('id', $pkList);

    $command = $this->builder->createFindCommand($table, new CDbCriteria());

    return Arr::indexBy($command->queryAll(), 'id');
  }
}