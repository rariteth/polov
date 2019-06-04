<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 */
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


      Yii::app()->clientScript->registerLinkTag('prev', 'link', $this->createAbsolutelyPageUrl($page));
    }

    // next page
    if( ($page = $currentPage + 1) >= $pageCount - 1 )
      $page = $pageCount - 1;
    Yii::app()->clientScript->registerLinkTag('next', 'link', $this->createAbsolutelyPageUrl($page));
  }

  protected function createAbsolutelyPageUrl($page)
  {
    return Yii::app()->getRequest()->getHostInfo().$this->createPageUrl($page);
  }
}