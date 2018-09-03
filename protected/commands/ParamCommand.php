<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.product.ParamManager');

class ParamCommand extends LoggingCommand
{
  /**
   * @var ParamManager
   */
  protected $paramManager;

  public function init()
  {
    parent::init();

    $this->paramManager = new ParamManager();
  }

  public function actionClearDoubleSpace($table, $field, $pk = 'id')
  {
    $table = SqlHelper::insertTablePrefix($table);
    if( array_search($table, Yii::app()->db->getSchema()->tableNames) === false )
    {
      $this->logger->error('Не найдена таблица '.$table);
      return;
    }

    $tableSchema = Yii::app()->db->getSchema()->getTable($table);
    if( !$tableSchema->getColumn($field) )
    {
      $this->logger->error('Не найдено поле '.$field.' в таблице '.$table);
      return;
    }

    if( !$tableSchema->getColumn($pk) )
    {
      $this->logger->error('Не найдено поле '.$pk.' в таблице '.$table);
      return;
    }

    $criteria = new CDbCriteria();
    $criteria->addSearchCondition($field, '  ');

    $idList = Yii::app()->db->commandBuilder
      ->createFindCommand($table, $criteria)
      ->queryColumn();

    if( !empty($idList) )
    {

      Yii::app()->db->commandBuilder
        ->createSqlCommand("UPDATE `{$table}` SET `{$field}` = REPLACE(`{$field}`, '  ', ' ') WHERE `{$pk}` IN (".implode(', ', $idList).")")
        ->execute();
    }
  }

  public function actionClearVariants()
  {
    $this->paramManager->removeVariantsWithoutAssignment();
  }

  public function actionClearEmptyCheckBox()
  {
    $count = $this->paramManager->removeEmptyCheckBox();

    echo 'Удалено не корректных параметров: '.$count.PHP_EOL;
  }

  public function actionChangeType($args)
  {
      if (empty($args) || count($args) < 2)
          throw new RuntimeException('id параметра и новый тип должны быть заданы');

      $last = count($args) - 1;

      for ($index = 0; $index < $last; $index++)
      {
          $this->paramManager->changeType($args[$index], $args[$last]);
      }
  }

  public function getOptionHelp()
  {
      $options = parent::getOptionHelp();
      foreach ($options as $k => $v)
      {
          if (false !== strpos($v, 'changeType'))
          {
              $options[$k] = 'changeType [id или key параметра [id2 [id3...]]] [тип, в который надо конвертировать параметры]';
          }
      }

      return $options;
  }
}