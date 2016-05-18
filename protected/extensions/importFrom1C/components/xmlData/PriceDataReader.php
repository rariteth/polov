<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');
Yii::import('frontend.share.helpers.XmlHelper');
Yii::import('frontend.share.helpers.Arr');
class PriceDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $productPriceInsertor;

  public function __construct()
  {
    parent::__construct();

    $this->productPriceInsertor = $this->dbManager->createTmpProductPriceInsertor();
  }

  /**
   * @link https://dev.1c-bitrix.ru/api_help/sale/xml/prices.php
   * @param FilterXmlReader $reader
   */
  public function readingPrice($reader)
  {
    $node = $reader->expand();
    $reader->nextAndFixPath();

    $id = XmlHelper::extractOne('Ид', $node);

    list($productId, $offerId) = explode('#', $id);
    foreach($this->getPrices($node) as $priceData)
    {
      $priceData['product_id'] = $productId;
      $priceData['offer_id'] = $offerId;

      $this->productPriceInsertor->addAttributes($priceData);
    }
    $this->productPriceInsertor->save();
  }

  public function finish()
  {
    $this->productPriceInsertor->save(true);
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getPrices($node)
  {
    return XmlHelper::getElementsListFromParent('Цены', array(
      'price_view' => 'Представление',
      'price_type' => 'ИдТипаЦены',
      'unit_price' => 'ЦенаЗаЕдиницу',
      'currency' => 'Валюта'
    ), $node);
  }
}