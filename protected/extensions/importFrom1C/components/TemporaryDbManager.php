<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.helpers.Arr');
class TemporaryDbManager
{
  const PRODUCT_TABLE = '{{__product}}';

  const CATEGORY_TABLE = '{{__category}}';

  const PROPERTY_TABLE = '{{__property}}';

  const VARIANT_TABLE = '{{__variant}}';

  const PRODUCT_ASSIGNMENT_TABLE = '{{__product_assignment}}';

  const PRODUCT_PARAMETER_TABLE = '{{__product_parameter}}';

  const PRODUCT_PRICE_TABLE = '{{__product_price}}';

  const PRODUCT_OFFER_TABLE = '{{__offer}}';

  const PRODUCT_OFFER_PARAMETER_TABLE = '{{__offer_parameter}}';

  const PRODUCT_OFFER_CHARACTERISTICS_TABLE = '{{__offer_characteristics}}';

  const GROUP_TABLE = '{{__group}}';

  public function createTable()
  {
    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_TABLE, array(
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
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    $sqlIndex = Yii::app()->db->schema->createIndex('id_primary', self::PRODUCT_TABLE, 'id', true);
    Yii::app()->db->commandBuilder->createSqlCommand($sqlIndex)->execute();

    $sql = Yii::app()->db->schema->createTable(self::GROUP_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PROPERTY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'parent_section_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'type' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::VARIANT_TABLE, array(
      'id' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    $sqlIndex = Yii::app()->db->schema->createIndex('id__parent', self::VARIANT_TABLE, array('id', 'parent'), true);
    Yii::app()->db->commandBuilder->createSqlCommand($sqlIndex)->execute();


    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_ASSIGNMENT_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'group_id' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_PARAMETER_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    $sqlIndex = Yii::app()->db->schema->createIndex('product_id__property_id__property_value', self::PRODUCT_PARAMETER_TABLE, array('product_id', 'property_id', 'property_value'), true);
    Yii::app()->db->commandBuilder->createSqlCommand($sqlIndex)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_PRICE_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'offer_id' => 'VARCHAR(255)',
      'price_view' => 'VARCHAR(255)',
      'price_type' => 'VARCHAR(255)',
      'unit_price' => 'VARCHAR(255)',
      'currency' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'product_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'barcode' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_PARAMETER_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    $sqlIndex = Yii::app()->db->schema->createIndex('offer_id__property_id__property_value', self::PRODUCT_OFFER_PARAMETER_TABLE, array('offer_id', 'property_id', 'property_value'), true);
    Yii::app()->db->commandBuilder->createSqlCommand($sqlIndex)->execute();

    $sql = Yii::app()->db->schema->createTable(self::PRODUCT_OFFER_CHARACTERISTICS_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
    $sqlIndex = Yii::app()->db->schema->createIndex('offer_id__name__value', self::PRODUCT_OFFER_CHARACTERISTICS_TABLE, array('offer_id', 'name', 'value'), true);
    Yii::app()->db->commandBuilder->createSqlCommand($sqlIndex)->execute();
  }

  public function clearTable()
  {
    $sql = $this->dropTableIfExist(self::PRODUCT_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::GROUP_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PROPERTY_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::VARIANT_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_ASSIGNMENT_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_PARAMETER_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_PRICE_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_PARAMETER_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_CHARACTERISTICS_TABLE);
    Yii::app()->db->commandBuilder->createSqlCommand($sql)->execute();
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductInsertor()
  {
    // в разных номенклатурах морут быть одинаковые продукты, пропускаим одинаковые ManyRecordInserter::INSERT_IGNORE_INTO_MODE
    return new ManyRecordInserter(self::PRODUCT_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpGroupInsertor()
  {
    return new ManyRecordInserter(self::GROUP_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpPropertyInsertor()
  {
    return new ManyRecordInserter(self::PROPERTY_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpVariantInsertor()
  {
    return new ManyRecordInserter(self::VARIANT_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductAssignmentInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_ASSIGNMENT_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductParameterInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_PARAMETER_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpProductPriceInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_PRICE_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_TABLE, 500);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferParameterInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_PARAMETER_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferCharacteristicsInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_CHARACTERISTICS_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  public function findProductPrices(array $idList, $type = 'Розница')
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $idList);
    $criteria->compare('price_type', $type);

    return $this->find(self::PRODUCT_PRICE_TABLE, $criteria, 'product_id');
  }

  public function findProductParameters(array $idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $idList);

    return Arr::indexBy($this->find(self::PRODUCT_PARAMETER_TABLE, $criteria), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function findProductVariants(array $idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('id', $idList);
    $variants = $this->find(self::VARIANT_TABLE, $criteria);

    return Arr::indexBy($variants, 'id', Arr::REPLACE_INDEX_TYPE);
  }

  public function findProductAssignments(array $idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $idList);

    return $this->find(self::PRODUCT_ASSIGNMENT_TABLE, $criteria, 'product_id');
  }

  public function findGroups()
  {
    return $this->find(self::GROUP_TABLE, new CDbCriteria(), 'id');
  }

  public function findProperties()
  {
    $criteria = new CDbCriteria();
    return $this->find(self::PROPERTY_TABLE, $criteria, 'id');
  }

  private function find($table, $criteria, $groupByField = null)
  {
    $command = Yii::app()->db->commandBuilder->createFindCommand($table, $criteria);
    return $groupByField ?  Arr::indexBy($command->queryAll(), $groupByField) : $command->queryAll();
  }

  private function dropTableIfExist($table)
  {
    return "DROP TABLE IF EXISTS ".Yii::app()->db->schema->quoteTableName($table);
  }
}