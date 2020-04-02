<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @property string $actionUrl
 */
class BPagination extends CPagination
{
  const MAX_PAGE_SIZE = PHP_INT_MAX;

  const DEFAULT_PAGE_SIZE = 50;

  /**
   * Массив элементов, используемых для вывода
   * в форме вариантов отображения элементов страниц
   * @var array
   */
  public $pageSizeList = [50 => 50, 100 => 100, 500 => 500, 1000 => 1000, 5000 => 5000, self::MAX_PAGE_SIZE => 'Все'];

  /** @var  int Идентефикатор переменной кол-ва элементов на странице */
  public $pageSizeVar;

  /** @var  string Url сабмита формы - выбора кол-ва элементов на странице */
  protected $_actionUrl;

  protected $_itemCount = 0;

  public function __construct($itemCount=0)
  {
    parent::setPageSize(static::DEFAULT_PAGE_SIZE);
    parent::__construct($itemCount);
  }

  public function setPageSize($value)
  {
    $value = $value <= 0 ? static::DEFAULT_PAGE_SIZE : $value;
    parent::setPageSize($value);
  }

  public function getPageSize()
  {
    if( !empty($_GET[$this->pageSizeVar]) )
    {
      parent::setPageSize($_GET[$this->pageSizeVar]);
    }

    return (int)parent::getPageSize() === 0 ? static::DEFAULT_PAGE_SIZE : parent::getPageSize();
  }

  /**
   * @param $val
   */
  public function setActionUrl($val)
  {
    $this->_actionUrl = $val;
  }

  /**
   * @return string
   */
  public function getActionUrl()
  {
    if( $this->_actionUrl === null )
    {
      $route = Yii::app()->controller instanceof CController ? Yii::app()->controller->route : '';
      $params = $_GET;
      unset($params[$this->pageSizeVar], $params['ajax']);
      $this->_actionUrl = Yii::app()->createUrl($route, $params);
    }

    return $this->_actionUrl;
  }

  /**
   * @return integer number of pages
   */
  public function getPageCount()
  {
    return (int)(($this->_itemCount + $this->getPageSize() - 1) / $this->getPageSize());
  }

  /**
   * @param integer $value total number of items.
   */
  public function setItemCount($value)
  {
    if( ($this->_itemCount = $value) < 0 )
      $this->_itemCount = 0;
  }

  /**
   * Создание формы для отображения вариантов количества элементов
   * @return string of form
   */
  public function getPageSizeForm()
  {
    $formProperties = ['class' => 'page-size'];
    $selector = str_replace(' ', '.', $formProperties['class']);

    $form = CHtml::beginForm($this->actionUrl, 'get', $formProperties);
    $form .= CHtml::tag('span', ['class' => 'page-size-title'], 'Отображать&nbsp;по: ');
    $form .= CHtml::dropDownList($this->pageSizeVar, $this->getPageSize(), $this->pageSizeList, ['class' => 'form-control input-sm']);
    $form .= CHtml::endForm();

    $formChangeHandler = <<<JS
$('body').on('change', '.{$selector} select', function(){
  if ( window.History.enabled ) {
      var url = $(this).parents('form').attr('action').split('?');
      var params = url[1] === undefined ? [] : $.deparam.querystring('?'+url[1]);
      params[$(this).attr('id')] = $(this).val();
      window.History.pushState(null, document.title, decodeURIComponent($.param.querystring(url[0], params)));
  } else {
      $(this).parents('.{$formProperties['class']}').submit();
  }
});
JS;
    Yii::app()->getClientScript()->registerScript('pageSizeChangeHandler', $formChangeHandler, CClientScript::POS_READY);

    return $form;
  }
}