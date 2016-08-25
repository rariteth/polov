<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 */
class BEditColumn extends BDataColumn
{
  public $type = 'html';

  public $openInNewWindow = false;

  protected $popup = false;

  protected function renderDataCellContent($row, $data)
  {
    if( $this->popup )
    {
      parent::renderDataCellContent($row, $data);
    }
    else
    {
      $htmlOptions = [];

      if( $this->openInNewWindow )
        $htmlOptions['target'] = '_blank';

      echo CHtml::link($data->{$this->name}, Yii::app()->controller->createUrl('update', array('id' => $data->id)), $htmlOptions);
    }
  }
}