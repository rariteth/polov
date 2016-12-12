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
    $criteria->params = [':location' => $location];

    $data = Yii::app()->db->commandBuilder->createFindCommand('{{product_assignment_content}}', $criteria)->queryAll(true, $criteria->params);

    $text = null;
    foreach($data as $row)
    {
      if(!empty($text['collection_id']))
      {
        continue;
      }

      if(!empty($row['collection_id']) && !empty($collection->id) && $row['collection_id'] == $collection->id)
      {
        $text = $row;
        continue;
      }

      if(!empty($text['type_id']))
      {
        continue;
      }

      if(!empty($row['type_id']) && !empty($type->id) && $row['type_id'] == $type->id)
      {
        $text = $row;
        continue;
      }

      if(!empty($text['section_id']) && !empty($section->id) && $row['section_id'] == $section->id)
      {
        continue;
      }

      if(!empty($row['section_id']))
      {
        $text = $row;
        continue;
      }
    }

    return $text === null ? null : $text['content'];
  }
}