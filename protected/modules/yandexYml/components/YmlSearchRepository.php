<?php
namespace argilla\modules\yandexYml\components;

class YmlSearchRepository extends YmlRepository
{
  public $offerCondition = [
    'condition' => 't.visible = 1',
  ];

  public $productCondition = [
    'condition' => "t.visible = 1",
  ];
}