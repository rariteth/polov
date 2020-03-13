<?php
namespace argilla\modules\assignment\models;

use SActiveRecordBehavior;

/**
 * Class DeleteAssignmentBehavior
 * @property \BackendActiveRecordTrait|\SActiveRecord $owner
 */
class DeleteAssignmentBehavior extends SActiveRecordBehavior
{
  public function afterDelete($event)
  {
    Assignment::model()->deleteByModel($this->owner);
  }
}