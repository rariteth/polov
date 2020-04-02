<?php

namespace argilla\core\grid;

use argilla\core\grid\abstracts\ImportGridInterface;
use Yii;

class ImportGridFactory
{
  public static function createGrid(string $className, $properties)
  {
    $widget = Yii::app()->getWidgetFactory()->createWidget(Yii::app()->controller, $className, $properties);
    $widget->init();
    return $widget;
  }

  public static function createImportGrid(string $className, $properties): ImportGridInterface
  {
    $grid = static::createGrid($className, $properties);
    return new ImportGridFacade($grid);
  }

}