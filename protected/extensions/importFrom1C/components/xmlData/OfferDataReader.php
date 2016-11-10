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
class OfferDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $offerInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $offerParameterInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $offerCharacteristicInsertor;

  protected $partitionId;

  public function init()
  {
    $this->offerInsertor = $this->dbManager->createTmpOfferInsertor();
    $this->offerParameterInsertor = $this->dbManager->createTmpOfferParameterInsertor();
    $this->offerCharacteristicInsertor = $this->dbManager->createTmpOfferCharacteristicsInsertor();
  }

  /**
   * @link https://dev.1c-bitrix.ru/api_help/sale/xml/offers.php
   *
   * @param FilterXmlReader $reader
   */
  public function readingOffer($reader)
  {
    $node = $reader->expand();
    $reader->nextAndFixPath();

    $items = $reader->extract(array(
      'version' => 'НомерВерсии',
      'delete' => 'ПометкаУдаления',
      'name' => 'Наименование',
      'barcode' => 'Штрихкод',
    ), $node);

    $offerId = XmlHelper::extractOne('Ид', $node);
    $productId = Arr::get(explode('#', $offerId), 0);

    $items['product_id'] = $productId;
    $items['offer_id'] = $offerId;
    $items['offer_partition_id'] = $this->partitionId;

    $this->offerInsertor->addAttributes($items);
    $this->offerInsertor->save();

    //  $details = $this->getDetails($node);

   /* Не используется
    foreach($characteristicsList = $this->getCharacteristics($node) as $characteristics)
    {
      $characteristics['offer_id'] = $offerId;
      $this->offerCharacteristicInsertor->addAttributes($characteristics);
    }
    $this->offerCharacteristicInsertor->save();*/

    foreach($properties = $this->getProperties($node) as $parameter)
    {
      $value = Arr::get($parameter, 'value');

      if( empty($value) )
        continue;

      $this->offerParameterInsertor->addAttributes(array(
        'offer_id' => $offerId,
        'partition_id' => $this->partitionId,
        'property_id' => Arr::get($parameter, 'id'),
        'property_value' => $value,
        'is_last_value' => !preg_match("/\w\w\w\w\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w\w\w\w\w\w\w\w\w|\w\w\w\w\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w\w\w\w\w\w\w\w\w\#\w\w\w\w\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w\w\w\w\w\w\w\w\w|true|false/", $value)
      ));
    }
    $this->offerParameterInsertor->save();
  }

  public function finish()
  {
    $this->offerInsertor->save(true);
    $this->offerParameterInsertor->save(true);
    $this->offerCharacteristicInsertor->save(true);
  }

  public function readingParentSection($reader)
  {
    $items = $reader->extract(array(
      'id' => 'Ид',
      'name' => 'Наименование',
      'partitionId' => 'ИдКаталога',
      'classId' => 'ИдКлассификатора'
    ));

    $this->partitionId = $items['id'];
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getDetails($node)
  {
    return XmlHelper::getElementsListFromParent('ЗначенияРеквизитов', array('name' => 'Наименование', 'value' => 'Значение'), $node);
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getProperties($node)
  {
    return XmlHelper::getElementsListFromParent('ЗначенияСвойств', array('id' => 'Ид', 'value' => 'Значение'), $node);
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getCharacteristics($node)
  {
    return XmlHelper::getElementsListFromParent('ХарактеристикиТовара', array('name' => 'Наименование', 'value' => 'Значение'), $node);
  }
}