<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterVariantWidget extends RowGridWidget
{
  public $header = 'Варианты фильтора';

  public function run()
  {
    if( !$this->isAvailable() )
      return;

    echo '<tr><th><label>'.$this->header.'</label></th><td>';
    //$this->renderButton();
    $this->renderGrid();
    echo '</td></tr>';
  }

  protected function getColumns()
  {
    return [
      [
        'name' => 'position',
        //'class' => 'OnFlyEditField',
        //'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Позиция',
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'variant',
        //'class' => 'OnFlyEditField',
        //'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Вариант',
        'htmlOptions' => ['class' => 'span1'],
      ],
      [
        'name' => 'alias',
        //'class' => 'OnFlyEditField',
        //'ajaxUrl' => Yii::app()->controller->createUrl($this->urlRoute.'/onflyedit'),
        'header' => 'Алиас',
        'htmlOptions' => ['class' => 'span1'],
      ]
    ];
  }
}