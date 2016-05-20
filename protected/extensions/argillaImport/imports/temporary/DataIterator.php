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
Yii::import('frontend.share.helpers.TreeHelper');

class DataIterator extends AbstractSqlIterator
{
  public $assignmentDelimiter = '@';

  protected $parameters;

  protected $parametersIsList;

  protected $prices;

  protected $variants;

  protected $assignments;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  protected $properties;

  protected $groups;

/*  protected $parentSections;

  protected $sections;

  protected $types;

  protected $subTypes;*/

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

    $t = 4;
  }

  protected function createParameter($parameter, $data)
  {
    if( !($property = $this->properties[$parameter['property_id']]) )
      throw new WarningException("Не найдено свойство с id = ".$parameter['property_id']." product_id = ".$data['id']);

    if( $parameter['is_last_value'] == 1 )
    {
      $value = $parameter['property_value'];
    }
    else
    {
      if( !($value = Arr::get($this->variants, $parameter['property_value'])) )
        throw new WarningException("Не найден вариант с id = ".$parameter['property_value']." product_id = ".$data['id']);
    }

    return array(
      'name' => $property['name'],
      'value' => $value
    );
  }

  protected function fillPrice(&$data)
  {
    if( !($prices = Arr::get($this->prices, $data['id'])) )
      return;

    // как обработать чены предложений???
    if( is_array(reset($prices)) )
      $data['price'] = reset($prices);
    else
      $data['price'] = $prices;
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
    if( $chain = TreeHelper::getChain($this->groups, $id) )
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
    $this->parametersIsList = array();
    $this->prices = array();
    $this->variants = array();
    $this->assignments = array();
  }

  protected function afterFetchData()
  {
    $this->prices = $this->dbManager->findProductPrices($this->getKeys());
    $this->parameters = $this->dbManager->findProductParameters($this->getKeys());

    foreach($this->parameters as $parameters)
    {
      foreach($parameters as $parameter)
      {
        if( $parameter['is_last_value'] == 1 )
          continue;

        $id = $parameter['property_value'];
        $this->parametersIsList[$id] = $id;
      }
    }


    if( !empty($this->parametersIsList) )
      $this->variants = $this->dbManager->findProductVariants($this->parametersIsList);

    $this->assignments = $this->dbManager->findProductAssignments($this->getKeys());
  }
}