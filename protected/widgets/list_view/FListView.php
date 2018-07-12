<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 */
Yii::import('zii.widgets.CListView');

class FListView extends CListView
{
  public $listName;

  public $separator = " ";

  public $template = "{pager}\n{items}\n{pager}";

  public $pager = array('class' => 'FLinkPager');

  public $ajaxUpdate = false;

  public $emptyText = 'Ни одного элемента не найдено';

  public $sorterTemplate;

  public $cssFile = false;

  public $afterAjaxUpdate = 'function(id, data){$.fn.yiiListView.afterAjaxHandler(id, data);}';

  public $columnsCount;

  public $lastItemClass = 'last';

  public $productDummy;

  public $pagerContainerTag = 'div';

  public $ajaxVar = null;

  public $beforeItemsBlock;

  public $afterItemsBlock;

  public function renderPager()
  {
    if( !$this->enablePagination )
      return;

    if( is_array($this->pager) )
    {
      $pager = $this->pager;
      if( isset($pager['class']) )
        $pagerClassName = Arr::cut($pager, 'class');
    }

    $pager['pages'] = $this->dataProvider->getPagination();
    $isRenderWrapper = $pager['pages']->pageCount > 1;

    $this->renderPagerWidget($isRenderWrapper, $pagerClassName, $pager);
  }

  public function renderSorter()
  {
    if( $this->sorterTemplate )
    {
      echo $this->sorterHeader;
      $this->owner->renderPartial($this->sorterTemplate, $this->viewData);
      echo $this->sorterFooter;
    }
    else
      parent::renderSorter();
  }

  public function renderEmptyText()
  {
    if( $this->emptyText )
      echo CHtml::tag('div', array('class' => 'empty m20'), $this->emptyText);
  }

  public function run()
  {
    $this->registerClientScript();

    if( $this->tagName !== null )
      echo CHtml::openTag($this->tagName, $this->htmlOptions)."\n";

    $this->renderContent();
    $this->renderKeys();

    if( $this->tagName !== null )
      echo CHtml::closeTag($this->tagName);
  }

  public function renderItems()
  {
    if( $this->itemsTagName !== null )
      echo CHtml::openTag($this->itemsTagName, array('class' => $this->itemsCssClass))."\n";

    if( isset($this->beforeItemsBlock) )
      echo $this->beforeItemsBlock;

    $data = $this->dataProvider->getData();
    if( ($n = count($data)) > 0 )
    {
      $owner = $this->getOwner();
      $viewFile = $owner->getViewFile($this->itemView);
      $j = 0;
      foreach($data as $i => $item)
      {
        $this->viewData['index'] = $i;
        $data = $this->viewData;
        $data['data'] = $item;
        $data['widget'] = $this;
        $owner->renderFile($viewFile, $data);
        if( $j++ < $n - 1 )
          echo $this->separator;
      }

      if( isset($this->productDummy) )
        for($i = 0; $i < $this->columnsCount - 1; $i++)
          echo ' '.$this->productDummy.' ';
    }
    else
      $this->renderEmptyText();

    if( isset($this->afterItemsBlock) )
      echo $this->afterItemsBlock;

    if( $this->itemsTagName !== null )
      echo CHtml::closeTag($this->itemsTagName);
  }

  public function renderKeys()
  {
    //не выводим клюячи если не нужен ajax
    if( !$this->ajaxUpdate && !$this->enableHistory )
      return;

    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->getRequest();
    echo '<!--noindex-->';
    echo CHtml::openTag('div', array(
      'class' => 'keys',
      'style' => 'display:none',
      'title' => $request instanceof FilterHttpRequest ? $request->getCurrentFilterUrl() : $request->getUrl(),
    ));
    foreach($this->dataProvider->getKeys() as $key)
      echo "<span>".CHtml::encode($key)."</span>";
    echo "</div>\n";
    echo '<!--/noindex-->';
  }

  public function registerClientScript()
  {
    $cs = Yii::app()->clientScript;
    // Отключаем кжширование фалов чтобы jquery.yiilistview.js не подключился 2 раза
    $cs->cachingScriptFile = false;
    parent::registerClientScript();
    $cs->cachingScriptFile = true;
    $cs->unregisterScriptFile($this->baseScriptUrl.'/jquery.yiilistview.js', CClientScript::POS_END);
  }

  /**
   * @return string
   */
  public function getColumnClass()
  {
    if( !empty($this->columnsCount) )
      return ($this->viewData['index'] + 1) % $this->columnsCount == 0 ? 'last' : '';
    else
      return '';
  }

  protected function renderPagerWidget($isRenderWrapper, $widgetClassName, $pager)
  {
    if( $isRenderWrapper && $this->pagerContainerTag )
      echo CHtml::openTag($this->pagerContainerTag, ['class' => $this->pagerCssClass]);

    $this->widget($widgetClassName, $pager);

    if( $isRenderWrapper && $this->pagerContainerTag )
      echo CHtml::closeTag($this->pagerContainerTag);
  }
}