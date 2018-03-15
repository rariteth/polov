<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.*');
Yii::import('frontend.share.exception.*');
Yii::import('frontend.share.components.*');

//Yii::import('backend.modules.product.models.BProduct');
Yii::import('backend.modules.product.modules.commonAssociation.models.BCommonAssociation');

class CommonAssociationWriter extends AbstractWriter
{
  /**
   * @var DaoProduct
   */
  public $dao;

  public function init()
  {
    $this->dao = new DaoProduct();
  }

  protected function prepareData(array $data)
  {
    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $this->safeWriteItem($itemData['src_id'], [$itemData['dst_id']], $itemData['group']);
  }

  protected function safeWriteItem($uniqueAttributeValue, $items, $group)
  {
    try
    {
      if( $product = $this->dao->getProductByAttributes(['id' => $uniqueAttributeValue]) )
      {
        foreach($items as $item)
        {
          if( $associatedProduct = $this->dao->getProductByAttributes(['id' => $item]) )
          {
            BCommonAssociation::model()->makeAssociation($product['id'], $associatedProduct['id'], 1, $group);
          }
        }
      }
      else
      {
        $this->logger->warning('Не удалась найти продукт '.$uniqueAttributeValue);
      }

    }
    catch(WarningException $e)
    {
      $this->logger->warning($e->getMessage());
    }
  }

  public function report()
  {
  }
}