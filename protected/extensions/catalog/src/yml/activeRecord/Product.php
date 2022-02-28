<?php


namespace argilla\catalog\yml\activeRecord;


/**
 * Class Product
 * @package argilla\catalog\yml\activeRecord
 * @property-read integer $id
 * @property-read integer $visible
 * @property-read integer $position
 * @property-read integer $dump
 * @property-read integer $available_for_order
 * @property-read integer $archive
 * @property-read integer $xml
 * @property-read string $url
 * @property-read string $name
 * @property-read string $yandex_name
 * @property-read string $articul
 * @property-read string $price
 * @property-read string $price_old
 * @property-read string $content
 *
 * @property-read Assignment | null $assignment
 * @property-read Partition | null $partition
 * @property-read Section | null $section
 * @property-read Type | null $type
 * @property-read Category | null $category
 * @property-read Image | null $image
 * @property-read Images | null $images
 * @property-read Offer[] $offers
 * @property ProductParam[] $params
 */
class Product extends \CActiveRecord
{


  // ------------------------------

  public function relations(): array
  {
    return [
      'assignment' => [
        self::HAS_ONE,
        Assignment::class,
        ['product_id' => 'id'],
        'condition' => 'assignment.default_select = 1'
      ],
      'partition' => [
        self::HAS_ONE,
        Partition::class,
        ['partition_id' => 'id'],
        'through' => 'assignment',
      ],
      'section' => [
        self::HAS_ONE,
        Section::class,
        ['section_id' => 'id'],
        'through' => 'assignment',
      ],
      'type' => [
        self::HAS_ONE,
        Type::class,
        ['type_id' => 'id'],
        'through' => 'assignment',
      ],
      'category' => [
        self::HAS_ONE,
        Category::class,
        ['category_id' => 'id'],
        'through' => 'assignment',
      ],
      'collection' => [
        self::HAS_ONE,
        Collection::class,
        ['collection_id' => 'id'],
        'through' => 'assignment',
      ],
      'offers' => [
        self::HAS_MANY,
        Offer::class,
        ['product_id' => 'id'],
      ],
      'image' => [
        self::HAS_ONE,
        Image::class,
        'parent',
        'on' => "type = 'main'",
      ],
      'images' => [
        self::HAS_MANY,
        Image::class,
        'parent',
        //'on' => "type = 'main'",
      ],
      'imageXml' => [
        self::HAS_ONE,
        Image::class,
        'parent',
        'on' => "xml = 1",
      ],
      'params' => [
        self::HAS_MANY,
        ProductParam::class,
        'product_id',
      ],
    ];
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product}}';
  }
  
  public function getParameters($paramIds = []): array
  {
    $data = [];
  
    $from = '{{product_param}} as param JOIN {{product_param_name}} as pn on(pn.id = param.param_id) LEFT JOIN {{product_param_variant}} as pv on(pv.id = param.variant_id)';
  
    $conditions = "param.product_id = {$this->id}";
    
    if( !empty($paramIds) )
      $conditions .= ' AND param.param_id in('.implode(', ', $paramIds).')';
  
    $command = new \CDbCommand($this->getDbConnection());
    $command->select('param.*, pn.name as pn_name, pv.name as pv_name');
    $command->from($from);
    $command->where($conditions);
  
    $data = [];
    foreach($command->query() as $row)
    {
      if( empty($row['pn_name']) )
        continue;
    
      $data[$row['pn_name']][$row['variant_id']] = (!empty($row['pv_name'])) ? $row['pv_name'] : $row['value'];
      $data[$row['pn_name']][$row['variant_id']] = (!empty($row['pv_name'])) ? $row['pv_name'] : $row['value'];
    }
  
    return $data;
  }
  
}
