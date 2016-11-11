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

class ProductDataReader extends AbstractDataReader
{
  /**
   * @var ManyRecordInserter
   */
  protected $productInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $productAssignmentInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $productParameterInsertor;

  protected $partitionId;

  public function init()
  {
   $this->productInsertor = $this->dbManager->createTmpProductInsertor();
   $this->productAssignmentInsertor = $this->dbManager->createTmpProductAssignmentInsertor();
   $this->productParameterInsertor = $this->dbManager->createTmpProductParameterInsertor();
  }

  /**
   * @link https://dev.1c-bitrix.ru/api_help/sale/xml/import.php
   * @param FilterXmlReader $reader
   */
  public function readingProduct($reader)
  {
    $node = $reader->expand();
    $reader->nextAndFixPath();

    $items = $this->saveProduct($node, $reader);

    foreach($groups = $this->getGroup($node) as $group)
    {
      $this->productAssignmentInsertor->addAttributes(array(
        'product_id' => Arr::get($items, 'id'),
        'group_id' => Arr::get($group, 'value'),
      ));
    }

    foreach($properties = $this->getProperties($node) as $parameter)
    {
      $value = Arr::get($parameter, 'value');

      if( empty($value) )
        continue;

      $this->productParameterInsertor->addAttributes(array(
        'product_id' => Arr::get($items, 'id'),
        'property_id' => Arr::get($parameter, 'id'),
        'property_value' => $value,
        'partition_id' => $this->partitionId,
        'is_last_value' => !preg_match("/\w\w\w\w\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w-\w\w\w\w\w\w\w\w\w\w\w\w|true|false/", $value)
      ));
    }
    $this->productParameterInsertor->save();

    $creator = $this->getCreator($node);
  }

  public function finish()
  {
    $this->productInsertor->save(true);
    $this->productAssignmentInsertor->save(true);
    $this->productParameterInsertor->save(true);
  }

  /**
   * @param FilterXmlReader $reader
   */
  public function readingParentSection($reader)
  {
    $items = $reader->extract(array(
      'id' => 'Ид',
      'name' => 'Наименование',
    ));

    $this->partitionId = $items['id'];
  }

  protected function setIfExtracted($findByName, $setAttribute, $inputArray, &$outputArray)
  {
    if( $value = XmlHelper::extractFromList($inputArray, 'name', 'value', $findByName) )
      $outputArray[$setAttribute] = $value;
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
    return XmlHelper::getElementsListFromParent('ЗначенияСвойств', array('id' => 'Ид', 'value' => 'Значение'), $node);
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
  protected function getCreator($node)
  {
    return XmlHelper::getElementsListFromParent('Изготовитель',  array(
      'id' => 'Ид',
      'name' => 'Наименование',
      'legalName' => 'ОфициальноеНаименование'
    ), $node);
  }

  protected function saveProduct($node, FilterXmlReader $reader)
  {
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
    $items['delete'] = intval($items['delete'] === 'true');
    $items['partition_id'] = $this->partitionId;

    $details = $this->getDetails($node);
    $this->setIfExtracted('ВидНоменклатуры', 'partition_name', $details, $items);
    $this->setIfExtracted('ТипНоменклатуры', 'type', $details, $items);
    $this->setIfExtracted('Полное наименование', 'fullName', $details, $items);
    $this->setIfExtracted('Код', 'code', $details, $items);
    $this->setIfExtracted('Бренд', 'brand', $details, $items);

    $this->productInsertor->addAttributes($items);
    $this->productInsertor->save();

    return $items;
  }
}