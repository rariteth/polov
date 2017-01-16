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
   * @var CDataProvider $data
   */
  protected $dataProvider;

  protected $gridColumns;

  public function init()
  {
    parent::init();

    $this->gridColumns = [
      ['name' => 'name', 'header' => 'Название'],
      [
        'class' => 'BButtonColumn',
        'template' => '{delete}',
        'deleteButtonUrl' => 'Yii::app()->controller->createUrl("/tag/tag/deleteTagItem", array("deleteTag[itemId]" => $data["id"], "deleteTag[id]" => "'.$this->model->id.'", "deleteTag[group]" => "'.$this->model->group.'"))'
      ],
    ];

    $tagItemDataManager = new BTagItemDataManager();
    $this->dataProvider = $tagItemDataManager->getDataProvider($this->model);
  }

  protected function renderGrid()
  {
    $this->controller->widget('BGridView', array(
      'dataProvider' => $this->dataProvider,
      'buttonsTemplate' => 'tag.views._button_add',
      'columns' => $this->gridColumns
    ));
  }
}