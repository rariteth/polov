<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BGiftsStatusBehavior
 * @property BProduct $owner
 * @mixin DaoProductBehavior
 * @mixin DaoAssociationBehavior
 */
class BGiftsStatusBehavior extends SActiveRecordBehavior
{
  /**
   * @var DaoProductBehavior
   */
  protected $daoProduct;

  public function init()
  {
    parent::init();

    $this->attachBehaviors([
      'daoProductBehavior' => ['class' => 'DaoProductBehavior'],
      'daoAssociationBehavior' => ['class' => 'DaoAssociationBehavior']
    ]);
  }

  public function onAfterAssociation(AssociationEvent $event)
  {
    if( $event->destination != 'BGift' )
      return;

    $associationData = $this->getAssociationsByAttributes(array('src' => get_class($this->owner), 'src_id' => $this->owner->id, 'dst' => 'BGift'));

    $updateData = ['gift' => empty($associationData) ? 0 : 1];
    $this->updateProduct($updateData, $this->owner->id);

    $this->owner->reindex();
  }
}