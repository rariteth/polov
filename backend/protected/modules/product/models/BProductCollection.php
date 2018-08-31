<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 */

/**
 * Class BProductCollection
 *
 * @method static BProductCollection model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $sync_id
 * @property integer $position
 * @property string $name
 * @property string $price
 * @property string $url
 * @property string $img
 * @property string $notice
 * @property string $content
 * @property integer $visible
 * @property string $delivery_time
 * @property string $dump
 * @property string $discontinued
 * @property string $without_products
 * @property string $hide_prices
 * @property integer $is_export_yandex
 *
 * @mixin BTreeAssignmentBehavior
 */
class BProductCollection extends BProductStructure
{
  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => 'img'
      ],
      'collectionCommandBehavior' => oboima\behavior\CollectionBehavior::class
    ];
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible, is_export_yandex', 'numerical', 'integerOnly' => true),
      array('url, delivery_time, sync_id', 'length', 'max' => 255),
      array('name, notice, content', 'safe'),
      array('dump, discontinued, without_products, hide_prices', 'numerical', 'integerOnly' => true),
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $t = $this->tableAlias;

    $criteria->compare($t.'.name', $this->name, true);
    $criteria->compare($t.'.url', $this->url, true);
    $criteria->compare($t.'.delivery_time', $this->delivery_time, true);
    $criteria->compare($t.'.sync_id', $this->sync_id, true);

    $boolFields = ['visible', 'is_export_yandex', 'dump', 'discontinued', 'without_products', 'hide_prices'];

    foreach ($boolFields as $field)
    {
        if ((int) $this->$field)
            $criteria->compare("{$t}.{$field}", $this->$field);
        elseif ('0' === (string) $this->$field)
            $criteria->addCondition("({$t}.{$field} = 0 OR {$t}.{$field} IS NULL)");
    }

    if ($b = $this->asa('facetAliasBehavior'))
    {
      /** @var FacetAliasBehavior $b */
      $b->getSearchCriteria($criteria);
    }

    return $criteria;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'is_export_yandex' => 'Выгрузка на ЯндексМаркет',
      'delivery_time' => 'Срок поставки',
      'dump' => 'Наличие',
      'discontinued' => 'Снято с производства',
      'without_products' => 'Скрыть ссылку на продукты ',
      'hide_prices' => 'Не отображать цены'
    ));
  }
}