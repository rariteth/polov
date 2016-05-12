<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.data.AbstractDataReader');

class ProductDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $productInsertor;

  public function __construct()
  {
    parent::__construct();

   $this->productInsertor = $this->dbManager->createTmpProductInsertor();
  }

  /**
   * @link https://dev.1c-bitrix.ru/api_help/sale/xml/import.php
   * @param FilterXmlReader $reader
   */
  public function readingProduct($reader)
  {
    $node = $reader->expand();
    $reader->next();

    $items = $reader->extract(array(
      'id' => 'Ид',
      'version' => 'НомерВерсии',
      'delete' => 'ПометкаУдаления',
      'barcode' => 'Штрихкод',
      'articul' => 'Артикул',
      'name' => 'Наименование',
      'notice' => 'Описание',
      'unit' => 'БазоваяЕдиница',
      //'image' => 'Картинка',
      'weight' => 'Вес',
    ), $node);

    $group = $this->getGroup($node);
    $properties = $this->getProperties($node);
    $details = $this->getDetails($node);
    $creator = $this->getCreator($node);

    $this->productInsertor->addAttributes($items);
    $this->productInsertor->save();
  }

  public function finish()
  {
    $this->productInsertor->save(true);
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getGroup($node)
  {
    if( $groupNode = XMLHelper::findElement('Группы', $node) )
    {
      return XmlHelper::extractList($groupNode);
    }

    return array();
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getProperties($node)
  {
    $properties = array();

    if( $propertiesNode = XMLHelper::findElement('ЗначенияСвойств', $node) )
    {
      foreach($propertiesNode->childNodes as $propertyNode)
      {
        if( $propertyNode->nodeType != XMLReader::ELEMENT )
          continue;

        $properties[] = XmlHelper::extract(array(
          'id' => 'Ид',
          'value' => 'Значение'
        ), $propertyNode);
      }
    }

    return $properties;
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getDetails($node)
  {
    $details = array();

    if( $detailsNode = XMLHelper::findElement('ЗначенияРеквизитов', $node) )
    {
      foreach($detailsNode->childNodes as $detailNode)
      {
        if( $detailNode->nodeType != XMLReader::ELEMENT )
          continue;

        $details[] = XmlHelper::extract(array(
          'name' => 'Наименование',
          'value' => 'Значение'
        ), $detailNode);
      }
    }

    return $details;
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getCreator($node)
  {
    if( $creatorNode = XMLHelper::findElement('Изготовитель', $node) )
    {
      return XmlHelper::extract(array(
        'id' => 'Ид',
        'name' => 'Наименование',
        'legalName' => 'ОфициальноеНаименование'
      ), $creatorNode);
    }

    return array();
  }
}