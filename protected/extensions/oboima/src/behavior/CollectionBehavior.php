<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\behavior;

use oboima\command\CollectionCommand;
use Yii, SActiveRecordBehavior;

Yii::import('share.behaviors.SActiveRecordBehavior');

class CollectionBehavior extends SActiveRecordBehavior
{
  /**
   * @var CollectionCommand
   */
  private $command;

  private $oldAttributes;

  /**
   * CollectionBehavior constructor.
   * @throws \CDbException
   */
  public function __construct()
  {
    $this->command = new CollectionCommand();
  }

  public function afterFind($event)
  {
    $this->oldAttributes = $this->owner->attributes;
    parent::afterFind($event);
  }

  public function afterSave($event)
  {
    if( $this->oldAttributes['dump'] != $this->owner->attributes['dump'] )
      $this->command->updateProductDump();

    if( $this->oldAttributes['hide_prices'] != $this->owner->attributes['hide_prices'] )
      $this->command->updateProductHidePrice();

    parent::afterSave($event);
  }

  /*  public function afterDelete($event)
  {
    Yii::app()->user->setFlash('success', 'Необходимо переиндексировать фильтр!');
    parent::afterDelete($event);
  }*/
}