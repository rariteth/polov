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
 */
class BGiftsStatusBehavior extends SActiveRecordBehavior
{
  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoAssociation
   */
  protected $daoAssociation;

  public function init()
  {
    parent::init();

    $this->daoProduct = new DaoProduct();
    $this->daoAssociation = new DaoAssociation();
  }

  public function onAfterAssociation(AssociationEvent $event)
  {
    if( $event->destination != 'BGift' )
      return;

    $associationData = $this->daoAssociation->getAssociationsByAttributes(array('src' => get_class($this->owner), 'src_id' => $this->owner->id, 'dst' => 'BGift'));

    $updateData = ['gift' => empty($associationData) ? 0 : 1];
    $this->daoProduct->updateProduct($updateData, $this->owner->id);

    $this->owner->reindex();
  }
}