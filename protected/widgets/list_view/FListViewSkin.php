<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 *
 * @property ProductController $owner
 *
 * Подключение:
 * <div class="short-filters-view-mode fl">
 *   <span class="label">Отображение</span>
 *   <?php $this->widget('FListViewSkin', array(
 *     'itemClass' => 'icon-list-toggle',
 *     'reverse' => true
 *   ))?>
 * </div>
 *
 *  Используется совместно с поведением TableListToggleBehavior
 */
class FListViewSkin extends CWidget
{
  public $itemHandlerClass = 'js-list-view-toggle';

  public $itemTag = 'link';

  public $itemClass = 'item';

  public $listId = 'product_list';

  public $tableClass = 'tablet-view';

  public $listClass = 'line-view';

  public $tableContent = '';

  public $listContent = '';

  public $reverse = false;

  private $links;

  public function init()
  {
    if( !Yii::app()->controller->asa('tableListToggleBehavior') )
      throw new CHttpException(500, 'Ошибка! Для корректной работы виджета FListViewSkin контроллер '.get_class(Yii::app()->controller).' должен иметь поведение tableListToggleBehavior');

    $this->links = array(
      array(
        'id' => 'line',
        'class' => $this->getSkinActiveClass('line'),
        'content' => $this->listContent
      ),
      array(
        'id' => 'tablet',
        'class' => $this->getSkinActiveClass('tablet'),
        'content' => $this->tableContent
      )
    );

    if( $this->reverse )
      $this->links = array_reverse($this->links);

    parent::init();
  }

  public function run()
  {
    $options = array('data-list-id' => $this->listId);

    foreach($this->links as $link)
    {
      $content = Arr::cut($link, 'content');
      if( $this->itemTag == 'link' )
        echo CHtml::link($content, '#', CMap::mergeArray($options, $link));
      else
        echo CHtml::tag($content, CMap::mergeArray($options, $link));
    }

    Yii::app()->clientScript->registerScript('skinHandlerScript', "
    $('body').on('click', '.{$this->itemHandlerClass}' ,function(e) {
      e.preventDefault();
      if( $(this).hasClass('is-active') )
        return;

      $.cookie('lineView', $(this).attr('id') === 'tablet' ? 0 : 1, {path: '/'});
      $.fn.yiiListView.update('{$this->listId}');
    });");
  }

  /**
   * @param $skinId
   *
   * @return string
   */
  private function getSkinActiveClass($skinId)
  {
    $classes = [$this->itemHandlerClass];
    if( !empty($this->itemClass))
      $classes[] = $this->itemClass;

    if( $skinId === 'tablet' )
    {
      $classes[] = $this->tableClass;
      if( $this->owner->isTable() )
        $classes[] = 'is-active';
    }
    else
    {
      $classes[] = $this->listClass;
      if( !$this->owner->isTable() )
        $classes[] = 'is-active';
    }

    return implode(' ', $classes);
  }
}