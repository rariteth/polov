<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class ProductAssignmentContentBehavior extends CBehavior
{
  /**
   * @param string $location
   * @param ProductSection | null $section
   * @param ProductType | null $type
   * @param ProductCollection | null $collection
   *
   * @return string | null
   */
  public function getAssignmentText($location, $section = null, $type = null, $collection = null)
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('location = :location AND section_id = :section AND type_id = :type AND collection_id = :collection');
    $criteria->addCondition('location = :location AND section_id = :section AND type_id = :type AND collection_id = 0', 'OR');
    $criteria->addCondition('location = :location AND section_id = :section AND type_id = 0 AND collection_id = 0', 'OR');
    $criteria->addCondition('visible = 1');

    $criteria->params = [
      ':location' => $location,
      ':section' => $section === null ? 0 : $section->id,
      ':type' => $type === null ? 0 : $type->id,
      ':collection' => $collection === null ? 0 : $collection->id,
    ];

    $data = Yii::app()->db->commandBuilder->createFindCommand('{{product_assignment_content}}', $criteria)->queryAll(true, $criteria->params);

    $text = array_reduce($data, function($text, $item) use($section, $type, $collection) {
      if(empty($text['collection_id']) && isset($item['collection_id']))
        return $item;

      if(empty($text['type_id']) && isset($item['type_id']))
        return $item;

      if(empty($text['section_id']) && isset($item['section_id']))
        return $item;

      return $text;
    }, null);

    return $text === null ? null : $text['content'];
  }
}