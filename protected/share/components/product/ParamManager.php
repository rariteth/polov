<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoParameter');
Yii::import('frontend.share.components.CurrentTransaction');

/**
 * Class ParamManager
 */
class ParamManager
{
  const TYPE_TEXT = 'text';

  const TYPE_CHECKBOX = 'checkbox';

  const TYPE_RADIO = 'radio';

  const TYPE_SELECT = 'select';

  /**
   * @var DaoParameter
   */
  protected $dao;

  /**
   * @var CurrentTransaction
   */
  protected $transaction;

  /**
   * @var CDbCommandBuilder
   */
  protected $builder;

  public function __construct()
  {
    $this->dao = new DaoParameter();
    $this->transaction = new CurrentTransaction();
    $this->builder = Yii::app()->db->getSchema()->commandBuilder;
  }

  public function transformTextParamTo($paramNameId, $newParamType)
  {
    if( !in_array($newParamType, [self::TYPE_RADIO, self::TYPE_CHECKBOX, self::TYPE_SELECT]) )
      throw new RuntimeException('Текстовый параметра можно изменить только на radio, checkbox или select');

    $this->transaction->beginTransaction();

    try
    {
      //Создаем варианты
      $this->builder->createSqlCommand("INSERT INTO `".DaoParameter::VARIANT_TABLE."`(`param_id`, `name`) 
          (SELECT DISTINCT param_id, param.value AS name FROM `".DaoParameter::PARAMETER_TABLE."` AS param 
          WHERE param_id = ".$paramNameId." AND param.value != '' AND NOT param.value IS NULL)")->execute();

      //Проставляем id вариантов
      $this->builder->createSqlCommand("UPDATE `".DaoParameter::PARAMETER_TABLE."` AS p
          JOIN `".DaoParameter::VARIANT_TABLE."` AS v ON v.param_id = p.param_id AND p.value = v.name
          SET p.variant_id = v.id WHERE p.param_id = ".$paramNameId)->execute();

      //Меняем тип параметра
      $this->changeTypeOnly($paramNameId, $newParamType);

      //Сбрасываем поле value
      $this->builder->createSqlCommand("UPDATE `".DaoParameter::PARAMETER_TABLE."` SET `value` = NULL WHERE `param_id` = ".$paramNameId)->execute();

      //Очищаем пупстые параметры
      $this->builder->createSqlCommand("DELETE FROM `".DaoParameter::PARAMETER_TABLE."` WHERE `value` IS NULL AND `variant_id` IS NULL")->execute();
    }
    catch(Exception $exception)
    {
      $this->transaction->rollbackTransaction();
    }

    $this->transaction->commitTransaction();
  }

  public function transformParamToText($paramNameId)
  {
    $this->transaction->beginTransaction();

    try
    {
      $this->builder->createSqlCommand("UPDATE `".DaoParameter::PARAMETER_TABLE."` AS p
        JOIN `".DaoParameter::VARIANT_TABLE."` AS v ON v.param_id = p.param_id AND p.variant_id = v.id
        SET p.value = v.name, p.variant_id = NULL WHERE p.param_id = {$paramNameId}")->execute();

      $this->changeTypeOnly($paramNameId, 'text');

      // Склеивание нескольких колонок с записью во временную таблицу
      $this->builder->createSqlCommand("CREATE TEMPORARY TABLE `temp_param_table` (
        SELECT id, (SELECT GROUP_CONCAT( DISTINCT p.value SEPARATOR  ', ' ) FROM `".DaoParameter::PARAMETER_TABLE."` AS p
        WHERE p.param_id = {$paramNameId} AND p.product_id = param.product_id ) AS value
        FROM `".DaoParameter::PARAMETER_TABLE."` AS param
        WHERE param.param_id = {$paramNameId})")->execute();

      $this->builder->createSqlCommand("UPDATE `".DaoParameter::PARAMETER_TABLE."` AS p
        JOIN temp_param_table AS t ON t.id = p.id
        SET p.value = t.value")->execute();

      $this->builder->createSqlCommand("DROP TABLE `temp_param_table`")->execute();

      // Удаление дублирующихся записей
      $this->builder->createSqlCommand("DELETE t1 FROM `".DaoParameter::PARAMETER_TABLE."` t1 JOIN `".DaoParameter::PARAMETER_TABLE."` t2
        ON t1.value = t2.value AND t1.product_id = t2.product_id AND t1.id < t2.id
        WHERE t1.`param_id` = {$paramNameId}")->execute();

      $this->builder->createSqlCommand("DELETE FROM `".DaoParameter::VARIANT_TABLE."` WHERE `param_id` = {$paramNameId}")->execute();
    }
    catch(Exception $exception)
    {
      $this->transaction->rollbackTransaction();
    }

    $this->transaction->commitTransaction();
  }

  /**
   * @param $paramNameId
   * @param $newType
   *
   * @throws CDbException
   */
  public function changeTypeOnly($paramNameId, $newType)
  {
    $this->builder->createSqlCommand("UPDATE `".DaoParameter::PARAMETER_NAME_TABLE."` SET `type` = '{$newType}' WHERE `id` = {$paramNameId}")->execute();
  }

  /**
   * @param $paramNameId
   *
   * @return array
   * @throws CException
   */
  public function getProductIdWithMultipleParams($paramNameId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'product_id';
    $criteria->compare('param_id', $paramNameId);
    $criteria->group = 'product_id';
    $criteria->having = 'COUNT( id ) >1';

    $productIdList = array_keys(Arr::indexBy($this->builder->createFindCommand(DaoParameter::PARAMETER_TABLE, $criteria)->queryAll(), 'product_id'));

    return $productIdList;
  }

  /**
   * Удаляет все варианты не привязанные к продуктам
   */
  public function removeVariantsWithoutAssignment()
  {
    $this->transaction->beginTransaction();

    $idList = Yii::app()->db->createCommand()
      ->select('v.id')
      ->from(DaoParameter::VARIANT_TABLE.' AS v')
      ->leftJoin(DaoParameter::PARAMETER_TABLE.' AS p', 'v.id = p.variant_id')
      ->where('p.id IS NULL')
      ->queryColumn();

    if( !empty($idList) )
    {
      $this->dao->deleteVariants(['id' => $idList]);
    }

    $this->transaction->commitTransaction();
  }

  public function removeEmptyCheckBox()
  {
    $idList = Yii::app()->db->createCommand()
      ->select('id')
      ->from(DaoParameter::PARAMETER_TABLE)
      ->where('variant_id IS NULL AND `value` IS NULL 
                  AND param_id IN ( SELECT id FROM  `'.DaoParameter::PARAMETER_NAME_TABLE.'` WHERE  `type` =  "checkbox")')
      ->queryColumn();

    if( !empty($idList) )
    {
      $this->dao->deleteParameters(['id' => $idList]);
    }

    return count($idList);
  }
}