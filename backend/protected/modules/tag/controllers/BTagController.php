<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BTagController extends BController
{
  public $position = 10;

  public $name = 'Теги';

  public $modelClass = 'BTag';

  public function actionAppendTag()
  {
    try
    {
      if( !($data = Yii::app()->request->getPost('appendTag')) )
        throw new RuntimeException("Ошибка. Не коректные данные");

      $tagManager = new TagManager();

      $tagName = Yii::app()->format->trim($data['name']);

      if( !$tag = BTag::model()->findByAttributes(array('name' => $tagName, 'group' => $data['group'])) )
      {
        $tag = $tagManager->createTag($tagName, $data['group']);
      }

      if( !TagItem::model()->findByAttributes(array('tag_id' => $tag->id, 'group' => $tag->group, 'item_id' => $data['itemId'])) )
      {
        $tagManager->bind($tag, $data['itemId']);
      }
    }
    catch(ModelValidateException $e)
    {
      throw new Http404Exception(500, $e->getMessage());
    }
  }

  public function actionAssignmentTag()
  {
    if( !$tag = BTag::model()->findByAttributes(array('id' => Yii::app()->request->getQuery('id'))) )
      throw new RuntimeException("Не найден tag c id = ".$this->id);

    if( $selectedElements = Yii::app()->request->getPost('elements') )
    {
      $list = array_filter($selectedElements, function ($element) {
        return $element == "true";
      });

      $tagManager = new TagManager();
      $tagManager->bindByIdList($tag, array_keys($list));
    }
  }

  public function actionDeleteTagItem()
  {
    if( $data = Yii::app()->request->getParam('deleteTag') )
    {
      if( $model = TagItem::model()->findByAttributes(array('tag_id' => $data['id'], 'group' => $data['group'], 'item_id' => $data['itemId'])) )
      {
        if( !$model->delete() )
          throw new WarningException('Не удалсь удалить tag');
      }
    }
  }

  public function actionClearTagItems($id)
  {
    $tagManager = new TagManager();
    $tagManager->clearTagItems($id);

    Yii::app()->request->redirect($this->createUrl('update', ['id' => $id]));
  }
}