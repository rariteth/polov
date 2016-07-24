<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BTagItemsWidget
 * @property BTag $model
 */
class BTagItemsWidget extends AbstractGridWidget
{
  /**
   * @var array $data
   */
  protected $data;

  protected $gridColumns;

  public function init()
  {
    parent::init();

    $this->gridColumns = array(
      array('name' => 'name', 'header' => 'Название'),
      array(
        'class' => 'BButtonColumn',
        'template' => '{delete}',
        'deleteButtonUrl' => 'Yii::app()->controller->createUrl("/tag/tag/deleteTagItem", array("deleteTag[itemId]" => $data["id"], "deleteTag[id]" => "'.$this->model->id.'", "deleteTag[group]" => "'.$this->model->group.'"))'
      ),
    );

    $tagItemDataManager = new BTagItemDataManager();
    $this->data = $tagItemDataManager->getDataByTag($this->model);
  }

  protected function renderGrid()
  {
    $grid = $this->controller->widget('BGridView', array(
      'dataProvider' => new CArrayDataProvider($this->data, array('pagination' => false)),
      'template' => "{buttons}\n{items}\n{buttons}\n{pager}\n{scripts}",
      'buttonsTemplate' => 'tag.views._button_add',
      'columns' => $this->gridColumns
    ));
  }
}