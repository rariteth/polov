<?php
class FLinkPager extends CLinkPager
{
  public $cssFile = false;

  public $footer;

  public $previousPageCssClass = 'previous';

  public $nextPageCssClass = 'next';

  public $selectedPageCssClass = 'active';

  public $renderFirstAndLast = false;

  public $renderNextAndPrevious = true;

  /**
   * Флаг влючает добавление тегов link prev/next в блоке head
   * @var bool
   */
  public $registerMetaPrevNext = true;

  public $hideMobileCssClass;

  public $showMobilBefore = 1;

  public $showMobilAfter = 1;

  public $showMobilBeforeEnd = 1;

  public $mobileSeparator;

  public function init()
  {
    if( !isset($this->htmlOptions['id']) )
      $this->htmlOptions['id'] = $this->getId();

    if( !isset($this->htmlOptions['class']) )
      $this->htmlOptions['class'] = 'pager';
  }

  public function run()
  {
    $this->registerClientScript();
    $buttons = $this->createPageButtons();

    $this->registerMetaPrevNext();

    if( !$this->renderFirstAndLast )
      $buttons = array_slice($buttons, 1, count($buttons) - 2);

    if( !$this->renderNextAndPrevious )
      $buttons = array_slice($buttons, 1, count($buttons) - 2);

    if( !empty($buttons) )
      echo $this->header;

    if( !empty($buttons) )
      echo CHtml::tag('ul', $this->htmlOptions, implode("\n", $buttons));

    echo $this->footer;
  }

  protected function createPageButton($label, $page, $class, $hidden, $selected)
  {
    $separator = '';
    if( $this->hideMobileCssClass && !$selected )
    {
      $diff = abs($page - $this->currentPage);
      $addMobileClass = false;
      if( $this->currentPage >= $page )
      {
        if( $diff > $this->showMobilBefore )
          $addMobileClass = true;
      }
      else
      {
        if( $diff > $this->showMobilAfter )
        {
          $addMobileClass = true;


          list($start, $end) = $this->getPageRange();
          if( $page > $end - $this->showMobilBeforeEnd )
          {
            if($this->mobileSeparator)
            {
              $separator = $this->mobileSeparator;
              $this->mobileSeparator = null;
            }
             $addMobileClass = false;
          }
        }

      }

      if($addMobileClass)
        $class .= ' '.$this->hideMobileCssClass;
    }
  
    if( $hidden || $selected )
      $class .= ' '.($hidden ? $this->hiddenPageCssClass : $this->selectedPageCssClass);
  
    if( $selected )
      $linck =  '<li class="'.$class.'">'.CHtml::link($label, null).'</li>';
    else
      $linck =  '<li class="'.$class.'">'.CHtml::link($label, $this->createPageUrl($page)).'</li>';
  
    return $separator.$linck;
  }

  protected function registerMetaPrevNext()
  {
    if( ($pageCount = $this->getPageCount()) <= 1 )
      return;

    $currentPage = $this->getCurrentPage();

    // prev page
    if( $currentPage > 0 )
    {
      if( ($page = $currentPage - 1) < 0 )
        $page = 0;


      Yii::app()->clientScript->registerLinkTag('prev', null, $this->createAbsolutelyPageUrl($page));
    }

    // next page
    if( ($page = $currentPage + 1) >= $pageCount - 1 )
      $page = $pageCount - 1;
    Yii::app()->clientScript->registerLinkTag('next', null, $this->createAbsolutelyPageUrl($page));
  }

  protected function createAbsolutelyPageUrl($page)
  {
    return Yii::app()->getRequest()->getHostInfo().$this->createPageUrl($page);
  }
}