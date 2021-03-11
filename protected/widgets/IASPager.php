<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class IASPager
 * @property FListView $owner
 */
class IASPager extends FLinkPager
{
  const NEXT_BUTTON_DONT_SHOW = -1; //не показывать кнопку "показать еще"

  const NEXT_BUTTON_SHOW_ALWAYS = 0; //показывать кнопку "показать еще" всегда

  public $listViewId;

  public $itemsContainer = '.vitrine.catalogue';

  public $itemSelector = '.product';

  public $pagerSelector = '.pager';

  public $nextSelector = '.next:not(.hidden) a';

  public $prevSelector = '.previous:not(.hidden) a';

  public $productDummySelector = '.product-dummy';

  public $options = array();

  public $triggerContainer = null;

  /**
   * @var int
   *  Показывать кнопку загрузить еще если текушая страуица меньше showButtonNextAfter
   *  можно указать self::NEXT_BUTTON_DONT_SHOW или self::NEXT_BUTTON_SHOW_ALWAYS
   */
  public $showButtonNextAfter = 10;

  /**
   * @var bool Показывать совместно с обысным пейджером
   */
  public $showWithPager = false;

  public function init()
  {
    if( empty($this->listViewId) )
      $this->listViewId = $this->owner->id;

    parent::init();

    if( $this->showWithPager )
    {
      $this->showButtonNextAfter = self::NEXT_BUTTON_SHOW_ALWAYS;
    }


    if( $this->isEnabledIas() &&  !$this->showWithPager )
      $this->htmlOptions = Arr::mergeElement($this->htmlOptions, ['class' => 'hidden-pager-block']);
  }

  public function run()
  {
    parent::run();
    $this->registerScript();
  }

  protected function isEnabledIas()
  {
    return Yii::app()->controller->asa('paginationBehavior') && Yii::app()->controller->isIas();
  }

  protected function registerScript()
  {
    Yii::app()->clientScript->registerCss(__CLASS__.'#css', '
    .hidden-pager-block {
      display: none;
    }');

    $options = CJavaScript::encode(CMap::mergeArray($this->options, [
      'container' => '#'.$this->listViewId.' '.$this->itemsContainer,
      'item' => $this->itemSelector,
      'pagination' => '#'.$this->listViewId.' '.$this->pagerSelector,
      'next' => '#'.$this->listViewId.' '.$this->nextSelector,
      'delay' => 300,
      'hidePagination' => intval(!$this->showWithPager),
    ]));

    $triggerOptions = CJavaScript::encode([
      'offset' => empty($this->showButtonNextAfter) ? -1 : $this->showButtonNextAfter,
      'text' => Yii::t('template', 'Показать еще'),
      'html' => '<div class="vitrine-more vitrine-more--wide ias-trigger ias-trigger-next text-center"><a>{text}</a></div>',
      'textPrev' => Yii::t('template', 'Показать предыдущие'),
      'htmlPrev' => '<div class="vitrine-more vitrine-more--wide ias-trigger ias-trigger-prev text-center m25"><a>{text}</a></div>',
      'triggerContainer' => $this->triggerContainer ? $this->triggerContainer : '#'.$this->listViewId,
    ]);

    $pagingOptions = CJavaScript::encode([]);

    $prevSelector = $this->showWithPager ? [] : ['prev' => $this->prevSelector];
    $historyOptions = CJavaScript::encode($prevSelector);

    Yii::app()->clientScript->registerScript(__CLASS__.'#'.$this->listViewId, "
      $('body')['argillaIasCreator']({
        iasOptions: {$options},
        triggerOptions: {$triggerOptions},
        pagingOptions: {$pagingOptions},
        historyOptions: {$historyOptions},
        productDummySelector: '{$this->productDummySelector}',
        loadingClass : 'list-view_loading',
        bottomLoadingClass : 'list-view_loading list-view_loading-bottom',
        listViewClass: 'list-view',
        iasIndex: '".PaginationBehavior::IAS."',
        debug: false,
      });
    ", CClientScript::POS_LOAD);

    if( $this->isEnabledIas() )
    {
      Yii::app()->clientScript->registerScript(__CLASS__.'#'.$this->listViewId.'#init', "
      $('body')['argillaIasCreator']('enabled');
    ", CClientScript::POS_LOAD);
    }
  }
}