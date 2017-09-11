<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('backend.modules.tag.models.TagItem');

class TagManager
{
  public function bindByIdList(BTag $tag, $idList)
  {
    $insertor = new ManyRecordInserter(TagItem::model()->tableName(), 1000, ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
    foreach($idList as $id)
    {
      $insertor->addAttributes([
        'tag_id' => $tag->id,
        'group' => $tag->group,
        'item_id' => $id
      ]);

      $insertor->save();
    }
    $insertor->save(true);
  }

  public function bind(BTag $tag, $itemId)
  {
    $tagItem = new TagItem();
    $tagItem->setAttributes(array(
      'tag_id' => $tag->id,
      'group' => $tag->group,
      'item_id' => $itemId
    ));

    if( !$tagItem->save() )
      throw new ModelValidateException($tagItem);
  }

  /**
   * @param $name
   * @param $group
   *
   * @return BTag
   * @throws ModelValidateException
   */
  public function createTag($name, $group)
  {
    $tag = new BTag();
    $tag->setAttributes([
      'name' => $name,
      'group' => $group
    ]);

    if( !$tag->save() )
      throw new ModelValidateException($tag);

    return $tag;
  }

  public function clearTagItems($tagId)
  {
    TagItem::model()->deleteAllByAttributes(['tag_id' => $tagId]);
  }
}
