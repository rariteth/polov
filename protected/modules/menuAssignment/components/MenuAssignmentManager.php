<?php

namespace argilla\modules\menuAssignment\components;

use argilla\modules\assignment\components\AbstractAssignmentManager;
use argilla\modules\menuAssignment\models\Menu;

class  MenuAssignmentManager extends AbstractAssignmentManager
{
  public $structureChain = ['partition', 'section', 'type', 'category'];

  public function getMenu(array $models)
  {
    $menu = [];

    if( !($menuAssignment = $this->findByModels($models)) )
      return [];

    foreach($menuAssignment->json_data as $item)
    {
      $menu[] = [
        'label' => $item['label'],
        'url' => $item['url'],
        'position' => $item['position'],
      ];
    }

    return $menu;
  }

  protected function getModelName()
  {
    return Menu::class;
  }
}