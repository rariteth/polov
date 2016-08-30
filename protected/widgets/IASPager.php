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
  public $listViewId;

  public $itemsContainer = '.vitrine.catalogue';

  public $itemSelector = '.product';

  public $pagerSelector = '.pager';

  public $nextSelector = '.next:not(.hidden) a';

  public $prevSelector = '.previous:not(.hidden) a';

  public $productDummySelector = '.product-dummy';

  public $options = array();

  public function init()
  {
    if( empty($this->listViewId) )
      $this->listViewId = $this->owner->id;

    parent::init();

    if( $this->isEnabledIas() )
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
      'delay' => 500,
    ]));

    $triggerOptions = CJavaScript::encode([
      'offset' => 10,
      'text' => Yii::t('template', 'Загрузить еще'),
      'html' => '<div class=\"ias-trigger ias-trigger-next s14\" style=\"text-align: center; cursor: pointer;\"><a>{text}</a></div>',
      'textPrev' => Yii::t('template', 'Загрузить предыдущие'),
      'htmlPrev' => '<div class=\"ias-trigger ias-trigger-prev s14 m10\" style=\"text-align: center; cursor: pointer;\"><a>{text}</a></div>'
    ]);

    $pagingOptions = CJavaScript::encode([]);
    $historyOptions = CJavaScript::encode([
      'prev' => $this->prevSelector
    ]);
    Yii::app()->clientScript->registerScript(__CLASS__.'#'.$this->listViewId, "
      $('body')['argillaIasCreator']({
        iasOptions: {$options},
        triggerOptions: {$triggerOptions},
        pagingOptions: {$pagingOptions},
        historyOptions: {$historyOptions},
        productDummySelector: '{$this->productDummySelector}',
        loadingClass : 'list-view-loading',
        bottomLoadingClass : 'list-view-loading-bottom',
        listViewClass: 'list-view',
        iasIndex: '".PaginationBehavior::IAS."',
        debug: false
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