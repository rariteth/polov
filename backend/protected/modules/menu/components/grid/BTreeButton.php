<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BTreeButton extends BButtonColumn
{
  public $template = '{add} {addElement} {update} {delete}';

  public function init()
  {
    $this->buttons['add'] = [
      'label' => 'Добавить меню',
      'icon' => 'pencil',
      'url' => [$this, 'createAddMenuUrl'],
      'click' => $this->getScript(),
      'options' => [
        'class' => 'add btn btn-primary btn-flat btn-xs fa fa-plus',
      ]
    ];

    $this->buttons['addElement'] = [
      'label' => 'Добавить элемент',
      'url' => [$this, 'createAddCustomMenuItemUrl'],
      'icon' => 'pencil',
      'click' => $this->getScript(),
      'options' => [
        'class' => 'add btn btn-primary btn-flat btn-xs fa fa-plus-circle',
      ]
    ];

    $this->buttons['update']['url'] = [$this, 'createUpdateUrl'];
    $this->buttons['update']['click'] = $this->getScript();

    $this->buttons['delete']['url'] = [$this, 'createDeleteUrl'];

    parent::init();
  }

  protected function renderButton($id, $button, $row, $data)
  {
    if( !isset(MenuTree::$typeNameList[$data['type']]) )
      return null;

    if(in_array($id, ['add', 'addElement']) && $data['type'] !== MenuTree::$menuType)
      return null;

    return parent::renderButton($id, $button, $row, $data);
  }

  protected function createAddMenuUrl($data)
  {
    return Yii::app()->createUrl('/menu/menu/create', ['parent' => $data['item_id'], 'popup' => true]);
  }

  protected function createAddCustomMenuItemUrl($data)
  {
    return Yii::app()->createUrl('/menu/menuCustomItem/create', ['parent' => $data['item_id'], 'popup' => true]);
  }

  protected function createDeleteUrl($data)
  {
    switch($data['type'])
    {
      case MenuTree::$menuType:
        return Yii::app()->createUrl('/menu/menu/delete', ['id' => $data['item_id']]);
      break;

      case MenuTree::$customMenuItemType:
        return Yii::app()->createUrl('/menu/menuCustomItem/delete', ['id' => $data['item_id']]);
      break;
    }

    return null;
  }

  protected function createUpdateUrl($data)
  {
    switch($data['type'])
    {
      case MenuTree::$menuType:
        return Yii::app()->createUrl('/menu/menu/update', ['id' => $data['item_id'], 'popup' => true]);
      break;

      case MenuTree::$customMenuItemType:
        return Yii::app()->createUrl('/menu/menuCustomItem/update', ['id' => $data['item_id'], 'popup' => true]);
      break;
    }

    return null;
  }

  protected function getScript()
  {
    $script = "function(e) {
      e.preventDefault();
      assigner.open(this.href, {
        'updateGridId' : '{$this->grid->id}',
      });
    }";

    return new CJavaScriptExpression($script);
  }
}