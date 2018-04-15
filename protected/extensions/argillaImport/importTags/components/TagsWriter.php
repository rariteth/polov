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
Yii::import('backend.modules.product.modules.Tags.models.BTags');

class TagsWriter extends AbstractWriter
{
  /**
   * @var DaoProduct
   */
  public $daoProduct;

  /**
   * @var DaoCommon
   */
  protected $daoTagItem;

  /**
   * @var DaoCommon
   */
  protected $daoTag;

  public function init()
  {
    $this->daoProduct = new DaoProduct();
    $this->daoTag = new DaoCommon('{{tag}}');
    $this->daoTagItem = new DaoCommon('{{tag_item}}');
  }

  protected function prepareData(array $data)
  {
    return $data;
  }

  protected function writeItem(array $itemData)
  {
    $this->safeWriteItem($itemData['tag_id'], [$itemData['item_id']], $itemData['group']);
  }

  protected function safeWriteItem($tagId, $itemsIdList, $group)
  {
    try
    {
      if( $tag = $this->daoTag->getOne(['id' => $tagId]) )
      {
        if( $products = $this->daoProduct->getProductsByAttributes(['id' => $itemsIdList]) )
        {
          foreach($products as $product)
          {
            $this->daoTagItem->insert([
              'tag_id' => $tag['id'],
              'item_id' => $product['id'],
              'group' => $group
            ]);
          }
        }
      }
      else
      {
        $this->logger->warning('Не удалась найти тег '.$tagId);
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