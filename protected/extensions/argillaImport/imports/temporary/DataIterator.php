<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.share.exception.WarningException');
Yii::import('frontend.share.components.AbstractSqlIterator');
Yii::import('frontend.share.helpers.Arr');

class DataIterator extends AbstractSqlIterator
{
  const EMPTY_LIST_VALUE = '00000000-0000-0000-0000-000000000000';

  public $assignmentDelimiter = '@';

  protected $parameters;

  protected $prices;

  protected $variants;

  protected $assignments;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  protected $properties;

  protected $groups;

  /**
   * @var FileLogManager
   */
  protected $logger;

  public function current()
  {
    $data = parent::current();
    $data['visible'] = 1;
    $this->fillPrice($data);
    $this->fillStructure($data);
    $this->fillParameters($data);

    return $data;
  }

  public function setLogger(FileLogManager $logger)
  {
    $this->logger = $logger;
  }

  protected function init()
  {
    parent::init();

    $this->dbManager = new TemporaryDbManager();
    $this->properties = $this->dbManager->findProperties();
    $this->groups = $this->dbManager->findGroups();
  }

  protected function fillParameters(&$data)
  {
    if( !($parameters = Arr::get($this->parameters, $data['id'])) )
      return;

    $resultParameters = array();

    foreach($parameters as $parameter)
    {
      try
      {
        $resultParameters[] = $this->createParameter($parameter, $data);
      }
      catch(WarningException $w)
      {
        $this->logger->warning($w->getMessage());
      }
    }

    $data['parameters'] = $resultParameters;
  }

  protected function createParameter($parameter, $data)
  {
    if( !($property = Arr::get($this->properties, $parameter['property_id'])) )
      throw new WarningException("Не найдено свойство с id = ".$parameter['property_id']." product_id = ".$data['id']);

    // Посмотреть в чем разница для секциий
    // Использовать привязку к родительскому разделу для param assignment
    $oneProperty = is_array(reset($property)) ? reset($property) : $property;

    $paramName = new ParamContainer($oneProperty['name'], $oneProperty['type'] == 'Справочник' ? ParamContainer::CHECKBOX : ParamContainer::TEXT);
    $value = $this->getParameterValue($parameter, $data);
    $paramName->setValue($value);

    return $paramName;
  }

  protected function getParameterValue($parameter, $data)
  {
    if( $parameter['is_last_value'] == 1 )
      return $parameter['property_value'];

    if( $parameter['property_value'] == self::EMPTY_LIST_VALUE )
      return null;

    if( !($valueRecord = Arr::get($this->variants, $parameter['property_value']))  )
    {
      throw new WarningException("Не найден вариант с id = ".$parameter['property_value']." product_id = ".$data['id']);
    }

    return $valueRecord['value'];
  }

  protected function fillPrice(&$data)
  {
    if( !($prices = Arr::get($this->prices, $data['id'])) )
      return;

    // как обработать цены предложений???
    if( is_array(reset($prices)) )
      $price= reset($prices);
    else
      $price = $prices;

    $data['price'] = $price['unit_price'];
  }

  protected function fillStructure(&$data)
  {
    if( !($assignment = Arr::get($this->assignments, $data['id'])) )
      return;

    $assignments = is_array(reset($assignment)) ? $assignment : array($assignment);

    foreach($assignments as $item)
    {
      $this->getStructure($item['group_id'], $data);
    }
  }

  protected function getStructure($id, &$data)
  {
    if( $chain = Arr::getChain($this->groups, $id) )
    {
      $level = 0;
      foreach($chain as $item)
      {
        $attributeName = 'group_'.$level;
        $name = $item['name'];
        if( !isset($data[$attributeName]) )
        {
          $data[$attributeName] = $name;
        }
        else // множественная привязка
        {
          $values = explode($this->assignmentDelimiter, $data[$attributeName]);

          if( !in_array($name, $values) )
          {
            $values[] = $name;
            $data[$attributeName]  = implode($this->assignmentDelimiter, $values);
          }
        }

        $level++;
      }
    }
  }

  protected function clearCache()
  {
    $this->parameters = array();
    $this->prices = array();
    $this->variants = array();
    $this->assignments = array();
  }

  protected function afterFetchData()
  {
    $this->prices = $this->dbManager->findProductPrices($this->getKeys());
    $this->parameters = $this->dbManager->findProductParameters($this->getKeys());

    $parametersIsList = $this->getParametersIdList();

    if( !empty($parametersIsList) )
      $this->variants = $this->dbManager->findProductVariants($parametersIsList);

    $this->assignments = $this->dbManager->findProductAssignments($this->getKeys());
  }

  protected function getParametersIdList()
  {
    $parametersIsList = array();

    foreach($this->parameters as $parameters)
    {
      foreach($parameters as $parameter)
      {
        if( $parameter['is_last_value'] == 1 )
          continue;

        $id = $parameter['property_value'];
        $parametersIsList[$id] = $id;
      }
    }

    return $parametersIsList;
  }
}