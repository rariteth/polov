<?php

Yii::import('frontend.components.event.listeners.*');

return [
  BProductAssignmentColumn::EVENT_DROPDOWN_FILTER_FILLED => [
    function($event, $className, &$list) {
      if($className != "BProductCollection")
        return;

      $dao = new DaoAssignment();
      $data = $dao->getAssignmentByStructure(['category', 'collection'], null, false);
      $groupedData = [];
      array_walk($data, function ($item) use(&$groupedData) {
        if(!empty($item['collection_id']) && !empty($item['category_id']))
          $groupedData[$item['collection_id']] = $item['category_name'];
      });

      array_walk($list, function (&$item, $key) use($groupedData) {
        if(isset($groupedData[$key]))
          $item = $item.'     -->     '.$groupedData[$key];
      });
    }
  ]
];