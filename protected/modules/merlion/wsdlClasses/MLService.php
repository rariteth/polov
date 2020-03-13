<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class MLService extends \SoapClient
{

    /**
     * @var array $classmap The defined classes
     */
    private static $classmap = array (
      'helloWorld' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\helloWorld',
      'helloWorldResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\helloWorldResponse',
      'getCatalog' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCatalog',
      'CatalogResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\CatalogResult',
      'ArrayOfCatalogResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfCatalogResult',
      'getCatalogResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCatalogResponse',
      'ArrayOfString' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfString',
      'getItems' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItems',
      'ItemsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsResult',
      'ArrayOfItemsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsResult',
      'getItemsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsResponse',
      'getItemsAvail' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsAvail',
      'ItemsAvailResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsAvailResult',
      'ArrayOfItemsAvailResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsAvailResult',
      'getItemsAvailResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsAvailResponse',
      'getShipmentDates' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentDates',
      'ShipmentDatesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ShipmentDatesResult',
      'ArrayOfShipmentDatesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfShipmentDatesResult',
      'getShipmentDatesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentDatesResponse',
      'getShipmentMethods' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentMethods',
      'ShipmentMethodsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ShipmentMethodsResult',
      'ArrayOfShipmentMethodsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfShipmentMethodsResult',
      'getShipmentMethodsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentMethodsResponse',
      'getCommandResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCommandResult',
      'CommandResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\CommandResult',
      'ArrayOfCommandResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfCommandResult',
      'getCommandResultResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCommandResultResponse',
      'getCommandResultDetails' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCommandResultDetails',
      'getCommandResultDetailsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCommandResultDetailsResponse',
      'setOrderHeaderCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setOrderHeaderCommand',
      'setOrderHeaderCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setOrderHeaderCommandResponse',
      'setOrderLineCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setOrderLineCommand',
      'setOrderLineCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setOrderLineCommandResponse',
      'getItemsProperties' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsProperties',
      'ItemsPropertiesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsPropertiesResult',
      'ArrayOfItemsPropertiesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsPropertiesResult',
      'getItemsPropertiesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsPropertiesResponse',
      'getItemsPropertiesSections' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsPropertiesSections',
      'ItemsPropertiesSectionsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsPropertiesSectionsResult',
      'ArrayOfItemsPropertiesSectionsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsPropertiesSectionsResult',
      'getItemsPropertiesSectionsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsPropertiesSectionsResponse',
      'getItemsImages' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsImages',
      'ItemsImagesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsImagesResult',
      'ArrayOfItemsImagesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsImagesResult',
      'getItemsImagesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsImagesResponse',
      'setAddOrderLineCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setAddOrderLineCommand',
      'setAddOrderLineCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setAddOrderLineCommandResponse',
      'setMoveOrderLineCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setMoveOrderLineCommand',
      'setMoveOrderLineCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setMoveOrderLineCommandResponse',
      'setDeleteOrderCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setDeleteOrderCommand',
      'setDeleteOrderCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setDeleteOrderCommandResponse',
      'setSignOrderCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setSignOrderCommand',
      'setSignOrderCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setSignOrderCommandResponse',
      'unsetSignOrderCommand' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\unsetSignOrderCommand',
      'unsetSignOrderCommandResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\unsetSignOrderCommandResponse',
      'getOrdersList' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrdersList',
      'OrdersListResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\OrdersListResult',
      'ArrayOfOrdersListResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfOrdersListResult',
      'getOrdersListResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrdersListResponse',
      'getOrderLines' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrderLines',
      'OrderLinesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\OrderLinesResult',
      'ArrayOfOrderLinesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfOrderLinesResult',
      'getOrderLinesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrderLinesResponse',
      'getOrderLinesGTD' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrderLinesGTD',
      'OrderLinesGTDResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\OrderLinesGTDResult',
      'ArrayOfOrderLinesGTDResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfOrderLinesGTDResult',
      'getOrderLinesGTDResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getOrderLinesGTDResponse',
      'getCounterAgent' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCounterAgent',
      'DictionaryResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\DictionaryResult',
      'ArrayOfDictionaryResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfDictionaryResult',
      'getCounterAgentResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCounterAgentResponse',
      'getContracts' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getContracts',
      'ContractsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ContractsResult',
      'ArrayOfContractsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfContractsResult',
      'getContractsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getContractsResponse',
      'getShipmentAgents' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentAgents',
      'getShipmentAgentsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getShipmentAgentsResponse',
      'getRepresentative' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getRepresentative',
      'RepresentativeResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\RepresentativeResult',
      'ArrayOfRepresentativeResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfRepresentativeResult',
      'getRepresentativeResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getRepresentativeResponse',
      'getEndPointDelivery' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getEndPointDelivery',
      'EndPointDeliveryResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\EndPointDeliveryResult',
      'ArrayOfEndPointDeliveryResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfEndPointDeliveryResult',
      'getEndPointDeliveryResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getEndPointDeliveryResponse',
      'getPackingTypes' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getPackingTypes',
      'getPackingTypesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getPackingTypesResponse',
      'getCurrencyRate' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCurrencyRate',
      'CurrencyRateResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\CurrencyRateResult',
      'ArrayOfCurrencyRateResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfCurrencyRateResult',
      'getCurrencyRateResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCurrencyRateResponse',
      'getCountry' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCountry',
      'getCountryResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getCountryResponse',
      'getItemsBarcodes' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsBarcodes',
      'ItemsBarcodesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ItemsBarcodesResult',
      'ArrayOfItemsBarcodesResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfItemsBarcodesResult',
      'getItemsBarcodesResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getItemsBarcodesResponse',
      'getLinkedItems' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getLinkedItems',
      'LinkedItemsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\LinkedItemsResult',
      'ArrayOfLinkedItemsResult' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\ArrayOfLinkedItemsResult',
      'getLinkedItemsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\getLinkedItemsResponse',
      'setLinkedItems' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setLinkedItems',
      'setLinkedItemsResponse' => 'argilla\\modules\\merlion\\api\\wsdlClasses\\setLinkedItemsResponse',
    );

    /**
     * @param array $options A array of config values
     * @param string $wsdl The wsdl file to use
     */
    public function __construct(array $options = array(), $wsdl = null)
    {
      foreach (self::$classmap as $key => $value) {
        if (!isset($options['classmap'][$key])) {
          $options['classmap'][$key] = $value;
        }
      }
      $options = array_merge(array (
      'features' => 1,
    ), $options);
      if (!$wsdl) {
        $wsdl = 'https://apitest.merlion.com/dl/mlservice3?wsdl';
      }
      parent::__construct($wsdl, $options);
    }

    /**
     * Hello World
     *
     * @param helloWorld $parameters
     * @return helloWorldResponse
     */
    public function helloWorld(helloWorld $parameters)
    {
      return $this->__soapCall('helloWorld', array($parameters));
    }

    /**
     * Справочник товарных групп
     *
     * @param getCatalog $parameters
     * @return getCatalogResponse
     */
    public function getCatalog(getCatalog $parameters)
    {
      return $this->__soapCall('getCatalog', array($parameters));
    }

    /**
     * Справочник товаров
     *
     * @param getItems $parameters
     * @return getItemsResponse
     */
    public function getItems(getItems $parameters)
    {
      return $this->__soapCall('getItems', array($parameters));
    }

    /**
     * Доступное количество товаров и цены
     *
     * @param getItemsAvail $parameters
     * @return getItemsAvailResponse
     */
    public function getItemsAvail(getItemsAvail $parameters)
    {
      return $this->__soapCall('getItemsAvail', array($parameters));
    }

    /**
     * Справочник доступных дат отгрузки
     *
     * @param getShipmentDates $parameters
     * @return getShipmentDatesResponse
     */
    public function getShipmentDates(getShipmentDates $parameters)
    {
      return $this->__soapCall('getShipmentDates', array($parameters));
    }

    /**
     * Справочник доступных методов отгрузки
     *
     * @param getShipmentMethods $parameters
     * @return getShipmentMethodsResponse
     */
    public function getShipmentMethods(getShipmentMethods $parameters)
    {
      return $this->__soapCall('getShipmentMethods', array($parameters));
    }

    /**
     * Результат обработки команды
     *
     * @param getCommandResult $parameters
     * @return getCommandResultResponse
     */
    public function getCommandResult(getCommandResult $parameters)
    {
      return $this->__soapCall('getCommandResult', array($parameters));
    }

    /**
     * Результат обработки команды
     *
     * @param getCommandResultDetails $parameters
     * @return getCommandResultDetailsResponse
     */
    public function getCommandResultDetails(getCommandResultDetails $parameters)
    {
      return $this->__soapCall('getCommandResultDetails', array($parameters));
    }

    /**
     * Команда для создания или редактирования заголовка заказа
     *
     * @param setOrderHeaderCommand $parameters
     * @return setOrderHeaderCommandResponse
     */
    public function setOrderHeaderCommand(setOrderHeaderCommand $parameters)
    {
      return $this->__soapCall('setOrderHeaderCommand', array($parameters));
    }

    /**
     * Команда для создания строки заказа
     *
     * @param setOrderLineCommand $parameters
     * @return setOrderLineCommandResponse
     */
    public function setOrderLineCommand(setOrderLineCommand $parameters)
    {
      return $this->__soapCall('setOrderLineCommand', array($parameters));
    }

    /**
     * Харатеристики товаров
     *
     * @param getItemsProperties $parameters
     * @return getItemsPropertiesResponse
     */
    public function getItemsProperties(getItemsProperties $parameters)
    {
      return $this->__soapCall('getItemsProperties', array($parameters));
    }

    /**
     * Справочник разделов характеристик
     *
     * @param getItemsPropertiesSections $parameters
     * @return getItemsPropertiesSectionsResponse
     */
    public function getItemsPropertiesSections(getItemsPropertiesSections $parameters)
    {
      return $this->__soapCall('getItemsPropertiesSections', array($parameters));
    }

    /**
     * Изображения товаров
     *
     * @param getItemsImages $parameters
     * @return getItemsImagesResponse
     */
    public function getItemsImages(getItemsImages $parameters)
    {
      return $this->__soapCall('getItemsImages', array($parameters));
    }

    /**
     * Команда для добавления товара в заказ
     *
     * @param setAddOrderLineCommand $parameters
     * @return setAddOrderLineCommandResponse
     */
    public function setAddOrderLineCommand(setAddOrderLineCommand $parameters)
    {
      return $this->__soapCall('setAddOrderLineCommand', array($parameters));
    }

    /**
     * Команда для переноса товара из заказа в заказ
     *
     * @param setMoveOrderLineCommand $parameters
     * @return setMoveOrderLineCommandResponse
     */
    public function setMoveOrderLineCommand(setMoveOrderLineCommand $parameters)
    {
      return $this->__soapCall('setMoveOrderLineCommand', array($parameters));
    }

    /**
     * Команда для удаления заказа
     *
     * @param setDeleteOrderCommand $parameters
     * @return setDeleteOrderCommandResponse
     */
    public function setDeleteOrderCommand(setDeleteOrderCommand $parameters)
    {
      return $this->__soapCall('setDeleteOrderCommand', array($parameters));
    }

    /**
     * Команда для подписи заказа
     *
     * @param setSignOrderCommand $parameters
     * @return setSignOrderCommandResponse
     */
    public function setSignOrderCommand(setSignOrderCommand $parameters)
    {
      return $this->__soapCall('setSignOrderCommand', array($parameters));
    }

    /**
     * Команда для снятия подписи заказа
     *
     * @param unsetSignOrderCommand $parameters
     * @return unsetSignOrderCommandResponse
     */
    public function unsetSignOrderCommand(unsetSignOrderCommand $parameters)
    {
      return $this->__soapCall('unsetSignOrderCommand', array($parameters));
    }

    /**
     * Список заказов
     *
     * @param getOrdersList $parameters
     * @return getOrdersListResponse
     */
    public function getOrdersList(getOrdersList $parameters)
    {
      return $this->__soapCall('getOrdersList', array($parameters));
    }

    /**
     * Список строк заказа
     *
     * @param getOrderLines $parameters
     * @return getOrderLinesResponse
     */
    public function getOrderLines(getOrderLines $parameters)
    {
      return $this->__soapCall('getOrderLines', array($parameters));
    }

    /**
     * Список строк заказа с ГТД
     *
     * @param getOrderLinesGTD $parameters
     * @return getOrderLinesGTDResponse
     */
    public function getOrderLinesGTD(getOrderLinesGTD $parameters)
    {
      return $this->__soapCall('getOrderLinesGTD', array($parameters));
    }

    /**
     * Справочник контрагентов
     *
     * @param getCounterAgent $parameters
     * @return getCounterAgentResponse
     */
    public function getCounterAgent(getCounterAgent $parameters)
    {
      return $this->__soapCall('getCounterAgent', array($parameters));
    }

    /**
     * Справочник договоров
     *
     * @param getContracts $parameters
     * @return getContractsResponse
     */
    public function getContracts(getContracts $parameters)
    {
      return $this->__soapCall('getContracts', array($parameters));
    }

    /**
     * Справочник агентов по доставке
     *
     * @param getShipmentAgents $parameters
     * @return getShipmentAgentsResponse
     */
    public function getShipmentAgents(getShipmentAgents $parameters)
    {
      return $this->__soapCall('getShipmentAgents', array($parameters));
    }

    /**
     * Справочник представителей
     *
     * @param getRepresentative $parameters
     * @return getRepresentativeResponse
     */
    public function getRepresentative(getRepresentative $parameters)
    {
      return $this->__soapCall('getRepresentative', array($parameters));
    }

    /**
     * Справочник конечных точек доставки
     *
     * @param getEndPointDelivery $parameters
     * @return getEndPointDeliveryResponse
     */
    public function getEndPointDelivery(getEndPointDelivery $parameters)
    {
      return $this->__soapCall('getEndPointDelivery', array($parameters));
    }

    /**
     * Справочник типов упаковки
     *
     * @param getPackingTypes $parameters
     * @return getPackingTypesResponse
     */
    public function getPackingTypes(getPackingTypes $parameters)
    {
      return $this->__soapCall('getPackingTypes', array($parameters));
    }

    /**
     * Справочник курса валюты
     *
     * @param getCurrencyRate $parameters
     * @return getCurrencyRateResponse
     */
    public function getCurrencyRate(getCurrencyRate $parameters)
    {
      return $this->__soapCall('getCurrencyRate', array($parameters));
    }

    /**
     * Справочник стран
     *
     * @param getCountry $parameters
     * @return getCountryResponse
     */
    public function getCountry(getCountry $parameters)
    {
      return $this->__soapCall('getCountry', array($parameters));
    }

    /**
     * Штрихкоды товаров (INT1178: метод для EAN)
     *
     * @param getItemsBarcodes $parameters
     * @return getItemsBarcodesResponse
     */
    public function getItemsBarcodes(getItemsBarcodes $parameters)
    {
      return $this->__soapCall('getItemsBarcodes', array($parameters));
    }

    /**
     * Привязки товаров партнера к товарам Мерлиона
     *
     * @param getLinkedItems $parameters
     * @return getLinkedItemsResponse
     */
    public function getLinkedItems(getLinkedItems $parameters)
    {
      return $this->__soapCall('getLinkedItems', array($parameters));
    }

    /**
     * Обновление/вставка привязок товаров партнера к товарам Мерлиона
     *
     * @param setLinkedItems $parameters
     * @return setLinkedItemsResponse
     */
    public function setLinkedItems(setLinkedItems $parameters)
    {
      return $this->__soapCall('setLinkedItems', array($parameters));
    }

}
