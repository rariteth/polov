<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример использования в Grid:
 *
 * 'columns' => array(
 *   array(
 *     'name' => 'color',
 *     'widget' => 'commonAssociation.components.BCommonAssociationButton',
 *     'header' => 'Цвета',
 *     'class' => 'BPopupColumn',
 *   )
 * )
 */
Yii::import('backend.modules.product.modules.commonAssociation.models.BCommonAssociation');

class BCommonAssociationButton extends BAssociationButton
{
  public $ajaxAction = '/product/commonAssociation/commonAssociation/association';

  protected $defaultParameters = [
    'BPkColumn[associationClass]' => 'commonAssociation.models.BCommonAssociation',
  ];

  public function init()
  {
    $this->parameters  = Arr::mergeElement($this->defaultParameters, $this->parameters);
    parent::init();
  }


  protected function getAssociationsCount($parameters)
  {
    return BCommonAssociation::model()->getCount($parameters['srcId'], $parameters['dst']);
  }
}