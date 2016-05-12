<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.ManyRecordInserter');
class TemporaryDbManager
{
  const PRODUCT_TEMPORARY_TABLE = '{{__product}}';

  const PARENT_SECTION_TEMPORARY_TABLE = '{{__parent_section}}';

  const SECTION_TEMPORARY_TABLE = '{{__section}}';

  const TYPE_TEMPORARY_TABLE = '{{__type}}';

  const SUB_TYPE_TEMPORARY_TABLE = '{{__sub_type}}';

  const CATEGORY_TEMPORARY_TABLE = '{{__category}}';

  const PROPERTY_TEMPORARY_TABLE = '{{__property}}';

  const VARIANT_TEMPORARY_TABLE = '{{__variant}}';

  public function createTable()
  {
    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'articul' => 'VARCHAR(255)',
      'articul' => 'VARCHAR(255)',
      'articul' => 'VARCHAR(255)',
      'articul' => 'VARCHAR(255)',
      'articul' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PARENT_SECTION_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::SECTION_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::TYPE_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::SUB_TYPE_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PROPERTY_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'parent_section_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'type' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::VARIANT_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    /*    Yii::app()->db->createCommand("CREATE TEMPORARY TABLE `".self::PRODUCT_TEMPORARY_TABLE."` (
          id VARCHAR(255),
          articul VARCHAR(255),
          name VARCHAR(500),
          unit VARCHAR(255),
          notice TEXT,
          category_name  VARCHAR(500),
          KEY `id` (`id`))")->execute();*/
  }

  public function clearTable()
  {
    $sql = Yii::app()->db->schema->dropTable(self::PRODUCT_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::PARENT_SECTION_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::SECTION_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::TYPE_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::SUB_TYPE_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::PROPERTY_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->dropTable(self::VARIANT_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpParentSectionInsertor()
  {
    return new ManyRecordInserter(self::PARENT_SECTION_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpSectionInsertor()
  {
    return new ManyRecordInserter(self::SECTION_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpTypeInsertor()
  {
    return new ManyRecordInserter(self::TYPE_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpSubTypeInsertor()
  {
    return new ManyRecordInserter(self::SUB_TYPE_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpPropertyInsertor()
  {
    return new ManyRecordInserter(self::PROPERTY_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpVariantInsertor()
  {
    return new ManyRecordInserter(self::VARIANT_TEMPORARY_TABLE, 500);
  }
}