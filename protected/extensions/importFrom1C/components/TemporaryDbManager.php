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

  const PRODUCT_ASSIGNMENT_TEMPORARY_TABLE = '{{__product_assignment}}';

  const PRODUCT_PARAMETER_TEMPORARY_TABLE = '{{__product_parameter}}';

  const PRODUCT_PRICE_TEMPORARY_TABLE = '{{__product_price}}';

  const PRODUCT_OFFER_TEMPORARY_TABLE = '{{__offer}}';

  const PRODUCT_OFFER_PARAMETER_TEMPORARY_TABLE = '{{__offer_parameter}}';

  const PRODUCT_OFFER_CHARACTERISTICS_TEMPORARY_TABLE = '{{__offer_characteristics}}';

  public function createTable()
  {
    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_TEMPORARY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'fullName' => 'VARCHAR(500)',
      'articul' => 'VARCHAR(255)',
      'notice' => 'TEXT',
      'unit' => 'VARCHAR(255)',
      'weight' => 'VARCHAR(255)',
      'brand' => 'VARCHAR(255)',
      'parent_section_name' => 'VARCHAR(255)',
      'type' => 'VARCHAR(255)',
      'code' => 'VARCHAR(255)',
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

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_ASSIGNMENT_TEMPORARY_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'group_id' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_PARAMETER_TEMPORARY_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_PRICE_TEMPORARY_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'offer_id' => 'VARCHAR(255)',
      'price_view' => 'VARCHAR(255)',
      'price_type' => 'VARCHAR(255)',
      'unit_price' => 'VARCHAR(255)',
      'currency' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_TEMPORARY_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'product_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'barcode' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_PARAMETER_TEMPORARY_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_CHARACTERISTICS_TEMPORARY_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ));
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    /*
       Yii::app()->db->createCommand("CREATE TEMPORARY TABLE `".self::PRODUCT_TEMPORARY_TABLE."` (
          id VARCHAR(255),
          articul VARCHAR(255),
          name VARCHAR(500),
          unit VARCHAR(255),
          notice TEXT,
          category_name  VARCHAR(500),
          KEY `id` (`id`))")->execute();
    */
  }

  public function clearTable()
  {
    $sql = $this->dropTableIfExist(self::PRODUCT_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PARENT_SECTION_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::SECTION_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::TYPE_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::SUB_TYPE_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PROPERTY_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::VARIANT_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_ASSIGNMENT_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_PARAMETER_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_PRICE_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_PARAMETER_TEMPORARY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_CHARACTERISTICS_TEMPORARY_TABLE);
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

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductAssignmentInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_ASSIGNMENT_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductParameterInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_PARAMETER_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductPriceInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_PRICE_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferParameterInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_PARAMETER_TEMPORARY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferCharacteristicsInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_CHARACTERISTICS_TEMPORARY_TABLE, 500);
  }

  private function dropTableIfExist($table)
  {
    return "DROP TABLE IF EXISTS ".Yii::app()->db->schema->quoteTableName($table);
  }
}