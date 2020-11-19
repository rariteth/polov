<?php

namespace argilla\modules\project\models;

use ActiveImageBehavior;
use AssociationBehavior;
use SActiveRecord;
use Yii;

/**
 * Class Project
 * @property int $id
 * @property int $position
 * @property string $date
 * @property string $name
 * @property string $description
 * @property string $content
 * @property int $visible
 * @method self visible()
 * @method static self model($className = __CLASS__)
 * @mixin ActiveImageBehavior
 * @mixin AssociationBehavior
 */
class Project extends SActiveRecord
{
  public function behaviors()
  {
    return [
      'imagesBehavior' => array('class' => ActiveImageBehavior::class, 'imageClass' => ProjectImage::class),
      'associationBehavior' => array('class' => 'frontend.models.behaviors.AssociationBehavior'),
    ];
  }

  public function getUrl()
  {
    return Yii::app()->createUrl('project/one', ['url' => $this->url]);
  }

  public function scopes()
  {
    return array(
      'visible' => array(
        'condition' => 'visible=1',
      ),
    );
  }
}