<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.tag.models.TagItem');

class BTagAssociation implements AssociationInterface
{
  public function getChecked($parameters)
  {
    $tagItem = TagItem::model()->findByAttributes([
      'group' => $parameters['src'],
      'tag_id' => $parameters['src_id'],
      'item_id' => $parameters['dst_id']
    ]);

    return !empty($tagItem);
  }

  public function getAssociatedKeys($data = null)
  {
    if( !isset($data) )
    {
      $data = Arr::extract($_GET, array('src', 'dst', 'srcId'));
    }

    if( isset($data['srcId']) )
    {
      $data['src_id'] = Arr::get($data, 'srcId');
    }

    unset($data['srcId']);

    return CHtml::listData(TagItem::model()->findAllByAttributes([
      'group' => $data['src'],
      'tag_id' => $data['src_id'],
    ]), 'item_id', 'item_id');
  }
}