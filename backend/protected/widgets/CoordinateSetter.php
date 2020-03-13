<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets
 */
class CoordinateSetter extends CWidget
{
  /** @var SActiveRecord */
  public $model;

  public $attribute;

  protected $className;

  public function init()
  {
    if( !isset($this->attribute) )
      throw new CHttpException(500, 'Не задано обязательное свойство attribute');

    if( !isset($this->model) )
      throw new CHttpException(500, 'Не задано обязательное свойство model');
  }

  public function run()
  {
    /**
     * @var BActiveForm|TbActiveForm $form
     */
    $form = $this->owner->form;

    if( method_exists($this->model, 'getId'))
      $id = $this->model->getId();
    else
      $id = $this->model->id;

    $url = Yii::app()->controller->createUrl('coordinates', array('popup' => true, 'primaryKey' => $id, 'attribute' => $this->attribute));

    echo CHtml::tag('div', array(
      'class' => 'coordinateSetter btn btn-default btn-sm fa fa-map-o',
      'data-iframeurl' => $url,
      'onClick' => 'assigner.apply(this, {width : "800", height : "500"}); return false',
    ), '');

    echo $form->textField($this->model, $this->attribute, array('class' => 'form-control'));
  }
}
