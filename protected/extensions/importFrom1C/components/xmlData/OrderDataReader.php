<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xmlData.AbstractDataReader');
Yii::import('frontend.extensions.importFrom1C.components.OrderWriter');
Yii::import('frontend.share.helpers.XmlHelper');
Yii::import('frontend.share.helpers.Arr');

class OrderDataReader extends AbstractDataReader
{
  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @var OrderWriter
   */
  protected $orderWriter;

  public function __construct($logger)
  {
    parent::__construct();

    $this->logger = $logger;
  }

  public function init()
  {
    $this->orderWriter = new OrderWriter();
  }

  public function readingOrder($reader)
  {
    try
    {
      $node = $reader->expand();
      $reader->nextAndFixPath();

      $orderData = $reader->extract([
        'id' => 'Ид',
        'number' => 'Номер',
        'version' => 'НомерВерсии',
        'delete' => 'ПометкаУдаления',
        'sum' => 'Сумма',
        'comment' => 'Комментарий',
      ], $node);

      $properties = $this->getProperties($node);
      Arr::insertIfExistsList($properties, $orderData, [
        'Статуса заказа ИД' => 'status_id',
        'Статус для ЛК' => 'status_for_user'
      ]);
      $orderData['elements'] = $this->getOrderElements($node);

      $this->orderWriter->writeData($orderData);
    }
    catch(WarningException $e)
    {
      $this->logger->warning($e->getMessage());
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
      throw  $e;
    }
  }

  public function finish()
  {
    // TODO: Implement finish() method.
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getProperties($node)
  {
    $properties = array();
    $data = XmlHelper::getElementsListFromParent('ЗначенияРеквизитов', ['name' => 'Наименование', 'value' => 'Значение'], $node);

    foreach($data as $array)
    {
      $value = Arr::get($array, 'value');
      $name = Arr::get($array, 'name');
      $properties[$name] = $value;
    }

    return $properties;
  }

  /**
   * @param DOMElement|DOMNode $node
   *
   * @return array
   */
  protected function getOrderElements($node)
  {
    $elementsList = [];

    if( $restsNode = XmlHelper::findElement('Товары', $node) )
    {
      foreach($restsNode->childNodes as $childNode)
      {
        if( $childNode->nodeType != XMLReader::ELEMENT )
          continue;

        $element = XmlHelper::extract([
          'id' => 'Ид',
          'name' => 'Наименование',
          'price' => 'Цена',
          'amount' => 'Количество',
          'sum' => 'Сумма',
        ], $childNode);

        $elementProperties = $this->getProperties($childNode);
        if( Arr::get($elementProperties, 'Отменено') === 'true' )
          $element['canceled'] = 1;

        $elementsList[] = $element;
      }
    }

    return $elementsList;
  }
}