<?php
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('backend.components.db.traits.*');
/**
 * Class BActiveRecord
 */
abstract class BActiveRecord extends SActiveRecord
{
  use BackendActiveRecordTrait;
}