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
class RestsDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $restInsertor;

  public function init()
  {
    $this->restInsertor = $this->dbManager->createTmpRestsInsertor();
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingOffer($reader)
  {
    $node = $reader->expand();
    $reader->nextAndFixPath();

    $items = array();
    $offerId = XmlHelper::extractOne('Ид', $node);
    $productId = Arr::get($offerId, 0, explode('#', $offerId));
    $items['product_id'] = $productId;
    $items['offer_id'] = $offerId;

    foreach($this->getRests($node) as $rest)
    {
      $restsData = Arr::mergeAssoc($rest, $items);
      $this->restInsertor->addAttributes($restsData);
    }
    $this->restInsertor->save();
  }

  public function finish()
  {
    $this->restInsertor->save(true);
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getRests($node)
  {
    $elementsList = array();

    if( $restsNode = XmlHelper::findElement('Остатки', $node) )
    {
      foreach($restsNode->childNodes as $childNode)
      {
        if( $childNode->nodeType != XMLReader::ELEMENT )
          continue;

        $elementsList[] = XmlHelper::getElementFromParent('Склад', array('warehouse_id' => 'Ид', 'amount' => 'Количество'), $childNode);
      }
    }

    return $elementsList;
  }
}