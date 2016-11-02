<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
abstract class BaseExportDataProvider extends CComponent
{
  /**
   * @var callable
   * Обработчик котороый будет заниматься обработкой данных
   */
  public $offerHandler;

  /**
   * @var  array
   * Указывается, какие дополнительные сущности надо подгрузить для текущего списка товаров
   * на каждой странице итератора
   */
  protected $fetch;

  /**
   * @var  array
   * Хранилище дополнительных сущностей для текущего списка товаров
   */
  protected $storage;

  /** @var  SqlIterator */
  protected $iterator;

  public function setIterator($iterator)
  {
    $this->iterator = $iterator;
    $this->iterator->attachEventHandler('onFetchData', [$this, 'onFlushStorage']);
  }

  public function getIterator()
  {
    return $this->iterator;
  }

  public function setFetch(array $arr)
  {
    foreach($arr as $k => $item)
    {
      $k = is_array($item) ? $k : $item;
      $this->fetch[$k] = is_array($item) ? $item : ['handler' => 'onFetch'.ucfirst($item)];
    }

    foreach($this->fetch as $fetch)
    {
      if(property_exists($this, $fetch['handler']));
      $this->iterator->attachEventHandler('onFetchData', [$this, $fetch['handler']]);
    }
  }

  public function getFetch()
  {
    return $this->fetch;
  }

  abstract public function getData();

  /**
   * Подтягиваем из хранилища, данные для продукта
   * @param $property*
   * @param $productId
   *
   * @return array
   */
  public function getForProduct($property, $productId)
  {
    $value = !empty($this->storage[$property][$productId]) ? $this->storage[$property][$productId] : [];
    return $value;
  }

  public function fetchAssignments(array $keys)
  {
    $criteria = new CDbCriteria();

    $criteria->select = "
      a.id, a.partition_id, a.section_id, a.collection_id, a.category_id, a.type_id, a.product_id,
      section.bitrix_id as section_bitrix_id, type.bitrix_id AS type_bitrix_id, collection.bitrix_id AS collection_bitrix_id,
      partition.name AS partition_name, partition.url AS partition_url, partition.position AS partition_position,
      section.name AS section_name, section.url AS section_url, section.position AS section_position, section.market_category AS section_market_category,
      type.name AS type_name, type.url AS type_url, type.position AS type_position, type.market_category AS type_market_category,
      collection.name AS collection_name, collection.url AS collection_url, collection.position AS collection_position, collection.market_category AS collection_market_category,
      category.name AS category_name, category.warranty AS category_warranty
    ";
    $criteria->join = "
        LEFT JOIN {{product_partition}} AS partition ON partition.id = a.partition_id
        LEFT JOIN {{product_section}} AS section ON section.id = a.section_id
        LEFT JOIN {{product_type}} AS type ON type.id = a.type_id
        LEFT JOIN {{product_collection}} AS collection ON collection.id = a.collection_id
        LEFT JOIN {{product_category}} AS category ON category.id = a.category_id
    ";
    $criteria->addInCondition('product_id', $keys);
    $assignments = $this->getCommand()->createFindCommand('{{product_assignment}}', $criteria, 'a')->queryAll();
    $assignments = Arr::index($assignments, 'id', 'product_id');
    $this->storage['assignments'] = $assignments;
  }

  public function fetchImages(array $keys)
  {
    $images = (new DaoProductImage())->getImagesByAttributes(['parent' => $keys, 'type' => 'main'], null, 'parent');
    $images = Arr::index($images, 'id', 'parent');
    $this->storage['images'] = $images;
  }

  public function fetchOffers(array $keys)
  {
    $offers = (new DaoOffer())->getOffersByAttributes(['product_id' => $keys]);
    $offers = Arr::index($offers, 'id', 'product_id');
    $this->storage['offers'] = $offers;
  }

  public function fetchParameters(array $keys)
  {
    $criteria = new CDbCriteria();
    $criteria->select = "
    param.id, param.product_id as product_id,  param.param_id, pname.name as param_name,
    param.variant_id, param.value as param_value, IF(param.variant_id is not null, pvar.name, param.value) AS value
    ";
    $criteria->join = '
      LEFT JOIN {{product_param_name}} AS pname ON pname.id = param.param_id
      LEFT JOIN {{product_param_variant}} AS pvar ON pvar.id = param.variant_id
    ';
    $criteria->addInCondition('param.product_id', $keys);
    $criteria->order = 'param.product_id, param.param_id';

    $parameters = $this->getCommand()->createFindCommand('{{product_param}}', $criteria, 'param')->queryAll();
    $parameters = Arr::index($parameters, 'id', ['product_id', 'param_id']);
    $this->storage['parameters'] = $parameters;
  }

  public function fetchOfferParameters(array $keys)
  {
    $criteria = new CDbCriteria();
    $criteria->select = "
    param.id, param.offer_id as offer_id,  param.param_id, pname.name as param_name, pname.sync_id as param_sync_id,
    param.variant_id, param.value as param_value, IF(param.variant_id is not null, pvar.name, param.value) AS value
    ";
    $criteria->join = '
      LEFT JOIN sportiv_product_param_name AS pname ON pname.id = param.param_id
      LEFT JOIN sportiv_product_param_variant AS pvar ON pvar.id = param.variant_id
      LEFT JOIN sportiv_product_offer AS offer ON offer.id = param.offer_id
    ';
    $criteria->addInCondition('offer.product_id', $keys);
    $criteria->order = 'offer.product_id, param.param_id';

    $parameters = $this->getCommand()->createFindCommand('{{product_offer_param}}', $criteria, 'param')->queryAll();
    $parameters = Arr::index($parameters, 'id', ['offer_id', 'param_id']);
    $this->storage['offerParameters'] = $parameters;
  }

  public function fetchRemainders(array $keys)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'o.id as offer_id, o.product_id, w.sync_id as warehouse_id, w.name as warehouse_name, r.amount';
    $criteria->join = "
      LEFT JOIN {{product_offer}} AS o ON o.sync_id = r.offer_sync_id
      LEFT JOIN {{warehouse}} AS w ON w.sync_id = r.warehouse_sync_id
    ";
    $criteria->addInCondition('o.product_id', $keys);
    $remainders = $this->getCommand()->createFindCommand('{{remainder}}', $criteria, 'r')->queryAll();
    $remainders = Arr::index($remainders, 'warehouse_id', ['product_id', 'offer_id']);
    $this->storage['remainders'] = $remainders;
  }

  protected function onFetchAssignments(CEvent $e)
  {
    $this->fetchAssignments($e->params['keys']);
  }

  protected function onFetchImages(CEvent $e)
  {
    $this->fetchImages($e->params['keys']);
  }

  protected function onFetchOffers(CEvent $e)
  {
    $this->fetchOffers($e->params['keys']);
  }

  protected function onFetchParameters(CEvent $e)
  {
    $this->fetchParameters($e->params['keys']);
  }

  protected function onFetchOfferParameters(CEvent $e)
  {
    $this->fetchOfferParameters($e->params['keys']);
  }

  protected function onFetchRemainders(CEvent $e)
  {
    $this->fetchRemainders($e->params['keys']);
  }

  protected function onFlushStorage(CEvent $e)
  {
    $this->storage = [];
  }

  protected function getCommand()
  {
    return Yii::app()->getDb()->getCommandBuilder();
  }

}