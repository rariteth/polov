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
}