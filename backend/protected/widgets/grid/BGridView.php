<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 */
Yii::import('bootstrap.widgets.TbGridView');

class BGridView extends TbGridView
{
  const FILTER_POS_SEPARATE = 'separate';

  public $enableHistory = true;

  public $template = "<div class='box box-default filters {is-collapsed}'>{filters}</div>
                      <div class='box box-default'>
                        <div class='box-body'>
                          <div class='row margin-bottom'>
                            <div class='col-sm-5'>{summary}</div>
                            <div class='col-sm-7'>{buttons}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'><div class='table-responsive' id='table-responsive'>{items}</div></div></div>
                          <div class='row'>
                            <div class='col-sm-1'>{pagesize}</div>
                            <div class='col-sm-11'>{pager}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'>{buttons}</div></div>
                        </div>
                      </div>{scripts}";

  public $buttonsTemplate = '//_form_button_create';

  public $filterPosition = 'separate';

  public $filterTools = [
    "<button type=\"button\" class=\"btn btn-box-tool js-tool-collapse\" data-widget=\"collapse\"><i class=\"fa fa-minus\"></i></button>",
  ];

  public $afterAjaxUpdate = 'notifyGridObservers';

  public $ajaxUpdate = 'flash-message';

  public $itemsCssClass = 'table-bordered table-hover items';

  public $ajaxUpdateError;

  public $hidePopupToggleColumns = true;

  /**
   * @var BActiveDataProvider
   */
  public $dataProvider;

  public $pagerCssClass = 'pull-right grid-pager';

  public $pager = array(
    'class' => 'CLinkPager',
    'htmlOptions' => array('class' => 'pagination'),
    'selectedPageCssClass' => 'active',
    'firstPageLabel' => false,
    'lastPageLabel' => false,
    'prevPageLabel' => '←',
    'nextPageLabel' => '→',
    'hiddenPageCssClass' => 'disabled',
    'header' => '',
  );

  public $filterColumns;

  public function init()
  {
    if( !isset($this->ajaxUpdateError) )
    {
      $this->ajaxUpdateError = 'function(xhr, textStatus, errorThrown, err){
        ajaxUpdateError(xhr, err);
      }';
    }

    $this->template = preg_replace('/{is-collapsed}/', $this->filterIsCollapsed() ? 'collapsed-box' : '', $this->template);
    parent::init();
  }

  public function renderFilters()
  {
    if( $this->filter !== null && $this->filterPosition === self::FILTER_POS_SEPARATE )
      $this->renderFilter();
  }

  public function filterIsCollapsed()
  {
    $cookies = Yii::app()->request->getCookies();
    $value = $cookies->contains('BACKEND_FILTERS_IS_COLLAPSED') ? $cookies['BACKEND_FILTERS_IS_COLLAPSED']->value : false;

    return $value === 'true' ? true : false;
  }

  public function renderFilter()
  {
    if( $this->filter === null )
      return;

    if( $this->filterPosition !== self::FILTER_POS_SEPARATE )
    {
      parent::renderFilter();
    }
    else
    {
      echo "<div class=\"box-header with-border {$this->filterCssClass}\"><i class=\"fa fa-filter\"></i><h3 class=\"box-title\">Фильтр</h3>";
      echo "<div class=\"box-tools pull-right\">";
      foreach($this->filterTools as $tool)
        echo $tool;
      echo "</div>";
      echo "</div>";

      echo '<div class="box-body filter-container">';
      foreach($this->columns as $column)
      {
        /**
         * @var BDataColumn $column
         */
        if( method_exists($column, 'isFilterEmpty') && !$column->isFilterEmpty() )
        {
          ob_start();
          $column->renderFilterCell();
          $filterItem = ob_get_clean();

          if( $column->filterItemContainer )
          {
            echo el($column->filterItemContainer, $filterItem);
          }
          else
          {
            echo $filterItem;
          }
        }
      }
      echo "<a href=\"".'?'.(!empty($this->owner->popup) ? 'popup=1' : '')."\" rel=\"tooltip\" class=\"btn btn-default btn-sm btn-flat\" title=\"Очистить\">Очистить</a>";
      echo "</div>\n";
    }
  }

  public function renderButtons()
  {
    if( !empty($this->buttonsTemplate) )
    {
      Yii::app()->controller->renderPartial($this->buttonsTemplate, array(
        'model' => !empty($this->filter) ? $this->filter : null,
        'grid' => $this
      ));
    }
  }

  public function renderPagesize()
  {
    if( $this->dataProvider instanceof BActiveDataProvider )
    {
      if( !empty($this->dataProvider->pagination) )
        echo $this->dataProvider->pagination->getPageSizeForm();
    }
  }

  public function renderScripts()
  {
    Yii::app()->clientScript->registerScript('notifyGridObservers', "function notifyGridObservers(id, data) {
      if( jQuery.fn.yiiGridView.observers )
        jQuery.fn.yiiGridView.notifyObservers(id, data);
      $(window).trigger('gridViewUpdated');
    }");

    $this->addObservers();
  }

  public function renderTableRow($row)
  {
    parent::renderTableRow($row);

    /**
     * @var BActiveRecord $model
     */

    $model = $this->dataProvider->data[$row];

    if( is_array($model) )
      return;

    foreach($model->behaviors() as $behaviorName => $array)
    {
      /**
       * @var CBehavior $behavior
       */
      if( !$behavior = $model->asa($behaviorName) )
        continue;

      if( $behavior->hasEvent('onAfterRenderTableRow') )
        $behavior->raiseEvent('onAfterRenderTableRow', new CEvent($this, array('model' => $model)));
    }
  }

  protected function addObservers()
  {
    $afterAjaxUpdate = "function(id) {
      jQuery('.tooltip').remove();
      jQuery('.flash').animate({opacity: 0.5}, 5000).fadeOut('fast');

      jQuery(\"[data-widget='collapse']\").closest('.box').boxWidget();
      if( window.initFiltersStateSaving ) initFiltersStateSaving();
    }";

    Yii::app()->clientScript->registerScript(
      'observers'.$this->id,
      "jQuery.fn.yiiGridView.addObserver('".$this->id."', $afterAjaxUpdate)",
      CClientScript::POS_READY
    );
  }

  protected function initColumns()
  {
    foreach($this->columns as $i => $column)
    {
      if( is_array($column) && !isset($column['class']) )
        $this->columns[$i]['class'] = 'BDataColumn';
      else if( Yii::app()->controller->popup )
      {
        if( in_array($column['class'], array('BButtonColumn', 'BPopupColumn')) )
        {
          unset($this->columns[$i]);
        }
        else if( in_array($column['class'], array('JToggleColumn', 'BToggleColumn')) && $this->hidePopupToggleColumns )
        {
          $this->columns[$i]['hideColumn'] = true;
        }
      }
    }

    parent::initColumns();
    $this->filterColumns();
  }


  protected function filterColumns()
  {
    if( !isset($this->filterColumns) )
      return;

    foreach($this->columns as $i => $column)
    {
      if( is_object($column) && property_exists($column, 'name') )
      {
        $field = $column->name;
      }
      else if( is_array($column) )
      {
        $field = Arr::get($column, 'name');
      }

      if( isset($field, $this->filterColumns[$field]) && $this->filterColumns[$field] == false )
      {
        unset($this->columns[$i]);
      }
    }
  }


  /**
   * @param mixed $text
   *
   * @return CDataColumn|TbDataColumn
   * @throws CException
   */
  protected function createDataColumn($text)
  {
    if( !preg_match('/^([\w\.]+)(:(\w*))?(:(.*))?$/', $text, $matches) )
      throw new CException(Yii::t('zii', 'The column must be specified in the format of "Name:Type:Label", where "Type" and "Label" are optional.'));

    $column = new BDataColumn($this);
    $column->name = $matches[1];

    if( isset($matches[3]) && $matches[3] !== '' )
      $column->type = $matches[3];

    if( isset($matches[5]) )
      $column->header = $matches[5];

    return $column;
  }
}
