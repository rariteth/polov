<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductDeleter extends AbstractLogClass
{
  /**
   * @var DaoProduct $dao
   */
  protected $dao;

  /**
   * @var DaoProductImage
   */
  protected $daoProductImage;

  /**
 * @var DaoParameter
 */
  protected $daoParameter;


  /**
   * @var DaoAssociation
   */
  protected $daoAssociation;

  /**
   * @var DaoAssignment
   */
  protected $daoAssignment;

  /**
   * @var OfferDeleter
   */
  protected $offerDeleter;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->dao = new DaoProduct;
    $this->daoProductImage = new DaoProductImage();
    $this->daoParameter = new DaoParameter();
    $this->daoAssociation = new DaoAssociation();
    $this->daoAssignment = new DaoAssignment();

    $this->offerDeleter = new OfferDeleter($logger);
  }

  public function deleteProductById($productId)
  {
    $this->daoParameter->deleteParameters(['product_id' => $productId]);
    $this->daoProductImage->deleteByAttributesWithFiles(['parent' => $productId], ['big', 'pre', 'small']);
    $this->daoAssociation->deleteAssociationByAttributes(['src_id' => $productId, 'src_frontend' => 'Product']);
    $this->daoAssociation->deleteAssociationByAttributes(['dst_id' => $productId, 'dst_frontend' => 'Product']);
    $this->offerDeleter->deleteByProductId($productId);
    $this->daoAssignment->deleteAssignmentsByAttributes(['product_id' => $productId]);
    $this->dao->deleteProductsByAttributes(['id' => $productId]);
    $this->deleteCommonAssociation($productId);
    $this->deleteTag($productId);
  }

  protected function deleteCommonAssociation($productId)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('pk', $productId);
    Yii::app()->db->schema->commandBuilder->createDeleteCommand('{{product_common_association}}', $criteria);
  }

  protected function deleteTag($productId)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('item_id', $productId);
    $criteria->compare('group', 'product');
    Yii::app()->db->schema->commandBuilder->createDeleteCommand('{{tag_item}}', $criteria);
  }
}