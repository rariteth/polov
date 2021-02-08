<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 */
class BPkColumn extends BDataColumn
{
  public $name = false;

  public $htmlOptions = array('class' => 'center span1');

  public $filter = false;

  public $header = '#';

  public $ajaxAction = 'association';

  public $ajaxUrl;

  public $associationClass = 'BAssociation';

  public $popup;

  protected $assocSrcId;

  protected $assocSrc;

  protected $assocDst;

  public function init()
  {
    if( is_null($this->popup) )
      $this->popup = Yii::app()->controller->popup;

    $this->assocSrcId = Yii::app()->request->getQuery('srcId');
    $this->assocSrc = Yii::app()->request->getQuery('src');
    $this->assocDst = Yii::app()->request->getQuery('dst');

    if( $this->ajaxUrl === null )
    {
      $this->ajaxUrl = Yii::app()->controller->createUrl(
        $this->ajaxAction, array('srcId' => $this->assocSrcId, 'src' => $this->assocSrc, 'dst' => $this->assocDst)
      );
    }

    parent::init();
  }

  public function renderFilterCell()
  {
    if( $this->filter !== false )
    {
      if( $this->isChangeIdForPopup() )
      {
        echo CHtml::label('Привязанные', null);
        echo CHtml::activeDropDownList($this->grid->filter, 'associated', CHtml::listData($this->grid->filter->yesNoList(), 'id', 'name'), array('id' => false, 'prompt' => '', 'class' => 'form-control col-xs-2 input-sm'));
      }
      else
      {
        parent::renderFilterCell();
      }
    }
  }

  protected function renderDataCellContent($row, $data)
  {
    if( $this->isChangeIdForPopup() )
      $this->renderPkCheckboxContent($data);
    else
    {
      if( method_exists($data, 'getPrimaryKey') )
        echo $data->getPrimaryKey();
    }
  }

  protected function renderPkCheckboxContent(CActiveRecord $data)
  {
    $parameters['src'] = $this->assocSrc;
    $parameters['src_id'] = $this->assocSrcId;
    $parameters['dst'] = $this->assocDst;
    $parameters['dst_id'] = $data->getPrimaryKey();

    $options = array(
      'type' => 'checkbox',
      'class' => 'select',
      'id' => 'pk_'.$data->getPrimaryKey(),
      'data-url' => $this->ajaxUrl
    );

    $association = Yii::createComponent($this->associationClass);

    if( !($association instanceof AssociationInterface) )
      throw new CHttpException(500, 'Класс '.get_class($association).' должен реализовывать интерфейс AssociationInterface');

    $status = $association->getChecked($parameters);
    if( $status )
      $options['checked'] = 'checked';
    else if( $status === null )
      $options['disabled'] = 'disabled';

    echo CHtml::tag('input', $options);
  }

  protected function isChangeIdForPopup()
  {
    return $this->popup && !Yii::app()->request->getParam('noChangeId');
  }
}