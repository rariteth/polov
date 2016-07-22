<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components
 */
Yii::import('frontend.share.components.SActiveDataProvider');
/**
 * Class FActiveDataProvider
 */
class FActiveDataProvider extends SActiveDataProvider
{
  /**
   * @param mixed $modelClass
   * @param array $config
   */
  public function __construct($modelClass, $config = array())
  {
    if( !isset($config['pagination']) )
      $config['pagination'] = new FPagination();

    $controller = Yii::app()->controller;
    if( isset($controller->pageSize) && $config['pagination'] )
      $config['pagination']->pageSize = $controller->pageSize;

    parent::__construct($modelClass, $config);
  }

  public function getDataRandom($refresh = false)
  {
    $data = parent::getData($refresh);
    shuffle($data);

    return $data;
  }
}