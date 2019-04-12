<?php
class FilterAttributesHelper
{
  public function getData($type, $parameter)
  {
    $list = [];
    switch($type)
    {
      case 'product':
        $list = $this->getProductAttributes($parameter);
        break;

      case 'assignment':
        $list = $this->getAssignmentAttributes($parameter);
        break;

      case 'parameter':
        $list = $this->getParameterAttributes($parameter);
        break;
    }

    return Yii::app()->controller->renderPartial('backend.modules.product.components.filterAttributesHelper.views.helper', [
      'type' => $type,
      'list' => $list,
    ], true);
  }

  protected function getProductAttributes($parameter = null)
  {
    $exceptions = ['id'];

    $productModel = new BProduct();
    $attributes = [];

    foreach($productModel->getMetaData()->columns as $column)
    {
      if( in_array($column->name, $exceptions) )
        continue;

      $attributes[$column->name] = [
        'label' => $productModel->getAttributeLabel($column->name),
        'active' => $parameter == $column->name
      ];
    }

    return $attributes;
  }

  protected function getAssignmentAttributes($parameter = null)
  {
    $structure = new BProductAssignment();

    $exceptions = ['id'];

    $attributes = [];

    foreach($structure->getMetaData()->columns as $column)
    {
      if( in_array($column->name, $exceptions) )
        continue;

      $attributes[$column->name] = [
        'label' => $structure->getAttributeLabel($column->name),
        'active' => $parameter == $column->name
      ];
    }

    return $attributes;
  }

  protected function getParameterAttributes($parameter = null)
  {
    $parameterManager = new ParameterManager();
    $dataProvider = $parameterManager->getGridDataProvider();

    $groupedAttributes = [];
    foreach($dataProvider->getData() as $item)
    {
      if( $item->parent == 1)
      {
        $groupedAttributes[$item->id] = [
          'name' => $item->name,
          'items' => []
        ];
      }
      else
      {
        $groupedAttributes[$item->parent]['items'][$item->id] = [
          'label' => $item->name,
          'active' => $parameter == $item->id
        ];

        if( $item->id == $parameter )
          $groupedAttributes[$item->parent]['active'] = 1;
      }
    }

    return $groupedAttributes;
  }
}