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

  const PRODUCT_OFFER_TABLE = '{{__offer}}';

  const OFFER_PRICE_TABLE = '{{__offer_price}}';

  const OFFER_PARAMETER_TABLE = '{{__offer_parameter}}';

  const OFFER_CHARACTERISTICS_TABLE = '{{__offer_characteristics}}';

  const GROUP_TABLE = '{{__group}}';

  const REST_TABLE = '{{__rest}}';

  const WAREHOUSE_TABLE = '{{__warehouse}}';

  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  /**
   * @var CDbSchema
   */
  private $schema;
  
  public function __construct()
  {
    $this->builder = Yii::app()->db->commandBuilder;
    $this->schema =  Yii::app()->db->schema;
  }

  public function createTable()
  {
    $sql = $this->schema->createTable(self::PRODUCT_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'fullName' => 'VARCHAR(500)',
      'articul' => 'VARCHAR(255)',
      'notice' => 'TEXT',
      'unit' => 'VARCHAR(255)',
      'weight' => 'VARCHAR(255)',
      'brand' => 'VARCHAR(255)',
      'partition_name' => 'VARCHAR(255)',
      'partition_id' => 'VARCHAR(255)',
      'type' => 'VARCHAR(255)',
      'code' => 'VARCHAR(255)',
      'delete' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id_primary', self::PRODUCT_TABLE, 'id', true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('delete', self::PRODUCT_TABLE, 'delete');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::GROUP_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
      'delete' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id', self::GROUP_TABLE, 'id', true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('delete', self::GROUP_TABLE, 'delete');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::PROPERTY_TABLE, array(
      'id' => 'VARCHAR(255)',
      'partition_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'type' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id__partition__name__type', self::PROPERTY_TABLE, array('id', 'partition_id', 'name', 'type'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::VARIANT_TABLE, array(
      'id' => 'VARCHAR(255)',
      'parent' => 'VARCHAR(255)',
      'partition_id' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id__parent', self::VARIANT_TABLE, array('id', 'parent'));
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('id_primary', self::VARIANT_TABLE, 'id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('id__parent__partition_id__value', self::VARIANT_TABLE, array('id', 'parent', 'partition_id', 'value'));
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::PRODUCT_ASSIGNMENT_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'group_id' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id_primary', self::PRODUCT_ASSIGNMENT_TABLE, 'product_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::PRODUCT_PARAMETER_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'partition_id' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();

    //$sqlIndex = $this->schema->createIndex('product_id__property_id__property_value', self::PRODUCT_PARAMETER_TABLE, array('product_id', 'property_id', 'property_value'), true);
    //$this->builder->createSqlCommand($sqlIndex)->execute();

    $sqlIndex = $this->schema->createIndex('id', self::PRODUCT_PARAMETER_TABLE, 'product_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::OFFER_PRICE_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'price_view' => 'VARCHAR(255)',
      'price_type' => 'VARCHAR(255)',
      'unit_price' => 'VARCHAR(255)',
      'currency' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id', self::OFFER_PRICE_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id__price_type', self::OFFER_PRICE_TABLE, array('offer_id', 'price_type'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::PRODUCT_OFFER_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'product_id' => 'VARCHAR(255)',
      'offer_partition_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'barcode' => 'VARCHAR(255)',
      'delete' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('product_id', self::PRODUCT_OFFER_TABLE, 'product_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id', self::PRODUCT_OFFER_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_partition_id', self::PRODUCT_OFFER_TABLE, 'offer_partition_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('product_id__offer_id', self::PRODUCT_OFFER_TABLE, array('offer_id', 'product_id'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('delete', self::PRODUCT_OFFER_TABLE, 'delete');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::OFFER_PARAMETER_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'property_id' => 'VARCHAR(255)',
      'partition_id' => 'VARCHAR(255)',
      'property_value' => 'VARCHAR(255)',
      'is_last_value' => 'TINYINT(1)'
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id__property_id__property_value', self::OFFER_PARAMETER_TABLE, array('offer_id', 'property_id', 'property_value'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('property_id', self::OFFER_PARAMETER_TABLE, 'property_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id', self::OFFER_PARAMETER_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('partition_id', self::OFFER_PARAMETER_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('property_id__offer_id', self::OFFER_PARAMETER_TABLE, array('offer_id', 'property_id'));
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::OFFER_CHARACTERISTICS_TABLE, array(
      'offer_id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
      'value' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id__name__value', self::OFFER_CHARACTERISTICS_TABLE, array('offer_id', 'name', 'value'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id', self::OFFER_CHARACTERISTICS_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::REST_TABLE, array(
      'product_id' => 'VARCHAR(255)',
      'offer_id' => 'VARCHAR(255)',
      'warehouse_id' => 'VARCHAR(255)',
      'amount' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('product_id__offer_id__warehouse_id', self::REST_TABLE, array('product_id', 'offer_id', 'warehouse_id'), true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('product_id', self::REST_TABLE, 'product_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();
    $sqlIndex = $this->schema->createIndex('offer_id', self::REST_TABLE, 'offer_id');
    $this->builder->createSqlCommand($sqlIndex)->execute();

    $sql = $this->schema->createTable(self::WAREHOUSE_TABLE, array(
      'id' => 'VARCHAR(255)',
      'name' => 'VARCHAR(255)',
    ), 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8');
    $this->builder->createSqlCommand($sql)->execute();
    $sqlIndex = $this->schema->createIndex('id', self::WAREHOUSE_TABLE, 'id', true);
    $this->builder->createSqlCommand($sqlIndex)->execute();
  }

  public function clearTable()
  {
    $sql = $this->dropTableIfExist(self::PRODUCT_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::GROUP_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PROPERTY_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::VARIANT_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_ASSIGNMENT_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_PARAMETER_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::OFFER_PRICE_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::PRODUCT_OFFER_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::OFFER_PARAMETER_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::OFFER_CHARACTERISTICS_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::REST_TABLE);
    $this->builder->createSqlCommand($sql)->execute();

    $sql = $this->dropTableIfExist(self::WAREHOUSE_TABLE);
    $this->builder->createSqlCommand($sql)->execute();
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
    return new ManyRecordInserter(self::GROUP_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpPropertyInsertor()
  {
    return new ManyRecordInserter(self::PROPERTY_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE); // кривые данные, временно используем INSERT_IGNORE_INTO_MODE
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpVariantInsertor()
  {
    return new ManyRecordInserter(self::VARIANT_TABLE, 500, ManyRecordInserter::INSET_INTO_MODE);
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
    return new ManyRecordInserter(self::OFFER_PRICE_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferInsertor()
  {
    return new ManyRecordInserter(self::PRODUCT_OFFER_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferParameterInsertor()
  {
    return new ManyRecordInserter(self::OFFER_PARAMETER_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpOfferCharacteristicsInsertor()
  {
    return new ManyRecordInserter(self::OFFER_CHARACTERISTICS_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpRestsInsertor()
  {
    return new ManyRecordInserter(self::REST_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createTmpWarehouseInsertor()
  {
    return new ManyRecordInserter(self::WAREHOUSE_TABLE, 500, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
  }

  public function findProductPrices(array $idList, $type = 'Розница')
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('offer_id', $idList);
    $criteria->compare('price_type', $type);

    return $this->find(self::OFFER_PRICE_TABLE, $criteria);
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
    $variants = Arr::indexBy($variants, 'partition_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $groupedVariants = array();
    foreach($variants as $partitionId => $list)
    {
      $groupedVariants[$partitionId] = Arr::indexBy($list, 'id', Arr::REPLACE_INDEX_TYPE); // Arr::REPLACE_INDEX_TYPE избавляет от дублей корявых данных
    }

    return $groupedVariants;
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
    return $this->find(self::PROPERTY_TABLE, $criteria);
  }

  public function findProductOffers(array $idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product_id', $idList);

    return Arr::indexBy($this->find(self::PRODUCT_OFFER_TABLE, $criteria), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function findProductOfferParameters(array $idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('offer_id', $idList);

    return Arr::indexBy($this->find(self::OFFER_PARAMETER_TABLE, $criteria), 'offer_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function findWarehouses()
  {
    return $this->find(self::WAREHOUSE_TABLE, new CDbCriteria());
  }

  public function findRemainders(array $offersIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('offer_id', $offersIdList);

    return $this->find(self::REST_TABLE, $criteria);
  }

  private function find($table, $criteria, $groupByField = null)
  {
    $command = $this->builder->createFindCommand($table, $criteria);
    return $groupByField ?  Arr::indexBy($command->queryAll(), $groupByField) : $command->queryAll();
  }

  private function dropTableIfExist($table)
  {
    return "DROP TABLE IF EXISTS ".$this->schema->quoteTableName($table);
  }
}