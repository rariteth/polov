<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.components.db
 */
Yii::import('frontend.share.components.SActiveRecord');
Yii::import('backend.components.db.traits.*');
Yii::import('backend.components.interfaces.IHasFrontendModel');
/**
 * Class BActiveRecord
 */
abstract class BActiveRecord extends SActiveRecord implements IHasFrontendModel
{
  use BackendActiveRecordTrait;

  public function init()
  {
    parent::init();

    if( $this->tableSchema->getColumn('last_modified') )
    {
      //Запрос добавления поля в схему ALTER TABLE  `таблица` ADD  `last_modified` DATETIME ON UPDATE CURRENT_TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

      $this->attachBehavior('CTimestampBehavior', [
        'class' => 'zii.behaviors.CTimestampBehavior',
        'createAttribute' => 'last_modified',
        'updateAttribute' => 'last_modified',
        'setUpdateOnCreate' => true
      ]);
    }
  }
}