<?php
/**
 * Привязка изображений к параметрам
 * Class BImageRelation
 * @property BProduct $owner;
 */
class BImageRelation extends SActiveRecordBehavior
{
  public $parameterNameKeys = [];

  private $grid;

  /** @var DaoParameter */
  private $daoParameter;

  public function init()
  {
    parent::init();

    $this->daoParameter = new DaoParameter();
  }

  public function configureImageGrid(ProductImageGrid $grid)
  {
    $this->grid = $grid;
    $columnData = $this->createColumnData();
    $this->setColumnData($columnData);
  }

  protected function createColumnData()
  {
    $paramNameList = $this->daoParameter->getParametersNameByAttributes(['`key`' => $this->parameterNameKeys], false, 'id');

    if( empty($paramNameList) )
      return [];

    $parameterList = $this->daoParameter->getParametersByAttributes(['param_id' => array_keys($paramNameList), 'product_id' => $this->owner->id]);
    $criteria = new CDbCriteria();
    $criteria->order = 'position';
    $criteria->addInCondition('id', CHtml::listData($parameterList, 'variant_id', 'variant_id'));

    $variantList = $this->daoParameter->getVariantsByCriteria($criteria);

    $columnData = [];
    foreach($variantList as $item)
    {
      if( !isset($columnData[$item['param_id']]) )
      {
        $columnData[$item['param_id']] = [
          'label' => $paramNameList[$item['param_id']]['name'],
          'items' => []
        ];
      }

      $jsonValue = json_encode(['parameter' => [$item['param_id'] => $item['id']]]);
      $item['jsonValue'] = $jsonValue;
      $columnData[$item['param_id']]['items'][$item['id']] = $item;
    }

    return $columnData;
  }

  protected function setColumnData($columnData)
  {
    foreach($columnData as $datum)
    {
      $this->grid->columns[] = array(
        'name' => 'filter',
        'header' => $datum['label'],
        'class' => 'OnFlyEditField',
        'dropDown' => CMap::mergeArray(array('[]' => 'Не задано'), CHtml::listData($datum['items'], 'jsonValue', 'name')),
        'gridId' => $this->grid->id,
        'htmlOptions' => array('class' => 'span2')
      );
    }
  }
}