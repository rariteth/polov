<?php

namespace argilla\elasticSearch\synonym\models;

use BackendActiveRecordTrait;

/**
 * Class BSearchSynonym
 * @property int $id
 * @property string $data
 */
class BSearchSynonym extends \SActiveRecord
{
  use BackendActiveRecordTrait;

  public function tableName(): string
  {
    return '{{seo_search_synonym}}';
  }

  public function rules(): array
  {
    return [
      ['data', 'safe'],
    ];
  }

  public function attributeLabels(): array
  {
    return [
      'data' => 'Синонимы',
    ];
  }
}