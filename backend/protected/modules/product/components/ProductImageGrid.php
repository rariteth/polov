<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.components
 */

/**
 * Class ProductImageGrid
 * @property BProduct $model
 */
class ProductImageGrid extends MultiImageGrid
{
  protected function gridColumns()
  {
    parent::gridColumns();

    /** @var BImageRelation $model */
    $model = $this->model;
    if( $model && $model->asa('imageRelation') )
      $model->configureImageGrid($this);

    $this->columns[] = array(
      'name' => 'xml',
      'header' => 'Xml',
      'class' => BToggleColumn::class,
      //'gridId' => $this->id,
      //'action' => 'imageXmlToggle',
      'ajaxUrl' => 'Yii::app()->controller->createUrl("imageXmlToggle", array("id" => $data["id"], "attribute" => "xml"))',
      'htmlOptions' => array('class' => 'span2')
    );
  }
}