<?php
class ElasticAttributesHelper
{
  public function getProductAttributes($parameter = null)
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

  public function getAssignmentAttributes($parameter = null)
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

  public function getParameterAttributes($parameter = null)
  {
    $data = BProductParamName::model()->search();

    $groupedAttributes = [];
    foreach($data->getData() as $item)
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