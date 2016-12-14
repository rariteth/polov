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
    $criteria->addCondition('visible = 1 and location = :location');
    $params = [':location' => $location];

    $criteria->addCondition('section_id = 0 OR section_id = :section');
    $params[':section'] = isset($section->id) ? $section->id : 0;

    $criteria->addCondition('type_id = 0 OR type_id = :type');
    $params[':type'] = isset($type->id) ? $type->id : 0;

    $criteria->addCondition('collection_id = 0 OR collection_id = :collection');
    $params[':collection'] = isset($collection->id) ? $collection->id : 0;

    $criteria->order = 'collection_id DESC, type_id DESC, section_id DESC';
    $criteria->params = $params;

    $data = Yii::app()->db->commandBuilder
      ->createFindCommand('{{product_assignment_content}}', $criteria)
      ->queryAll(true, $criteria->params);

    return empty($data) ? null : reset($data)['content'];
  }
}