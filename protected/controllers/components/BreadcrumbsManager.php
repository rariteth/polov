<?php

namespace argilla\controllers\components;

use argilla\components\url\interfaces\HasUrlInterface;
use Yii;

/**
 * Class BreadcrumbsManager
 */
class BreadcrumbsManager
{
  public function createByModelsList(array $modelsList)
  {
    foreach($modelsList as $model)
    {
      if( $model instanceof HasUrlInterface )
        $this->createBreadcrumbItem($model);
    }
  }

  /**
   * @param array $elements ['name' => 'urlArray']
   */
  public function add(array $elements)
  {
    foreach($elements as $key => $value)
    {
      Yii::app()->controller->breadcrumbs[$key] = $value;
    }
  }

  public function addLast(string $name)
  {
    Yii::app()->controller->breadcrumbs[0] = $name;
  }

  private function createBreadcrumbItem(HasUrlInterface $model)
  {
    if( isset($model->name) )
    {
      Yii::app()->controller->breadcrumbs[$model->name] = $model->getUrl()->getRaw();
    }
  }
}