<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class OrdersListResult
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var string $PostedDocumentNo
     */
    protected $PostedDocumentNo = null;

    /**
     * @var string $TNN
     */
    protected $TNN = null;

    /**
     * @var string $OrderDate
     */
    protected $OrderDate = null;

    /**
     * @var string $Manager
     */
    protected $Manager = null;

    /**
     * @var string $Contact
     */
    protected $Contact = null;

    /**
     * @var string $ShipmentMethod
     */
    protected $ShipmentMethod = null;

    /**
     * @var string $ShipmentMethodCode
     */
    protected $ShipmentMethodCode = null;

    /**
     * @var string $ShipmentDate
     */
    protected $ShipmentDate = null;

    /**
     * @var string $ActualShipmentDate
     */
    protected $ActualShipmentDate = null;

    /**
     * @var string $CounterpartyClient
     */
    protected $CounterpartyClient = null;

    /**
     * @var string $CounterpartyClientCode
     */
    protected $CounterpartyClientCode = null;

    /**
     * @var string $ShippingAgent
     */
    protected $ShippingAgent = null;

    /**
     * @var string $ShippingAgentCode
     */
    protected $ShippingAgentCode = null;

    /**
     * @var string $EndCustomer
     */
    protected $EndCustomer = null;

    /**
     * @var string $PostingDescription
     */
    protected $PostingDescription = null;

    /**
     * @var string $Weight
     */
    protected $Weight = null;

    /**
     * @var float $Volume
     */
    protected $Volume = null;

    /**
     * @var float $Amount
     */
    protected $Amount = null;

    /**
     * @var float $AmountRUR
     */
    protected $AmountRUR = null;

    /**
     * @var string $WillDeleteTomorrow
     */
    protected $WillDeleteTomorrow = null;

    /**
     * @var string $Status
     */
    protected $Status = null;

    /**
     * @var string $EndPointCity
     */
    protected $EndPointCity = null;

    /**
     * @var string $EndPointAdress
     */
    protected $EndPointAdress = null;

    /**
     * @var string $EndPointContact
     */
    protected $EndPointContact = null;

    /**
     * @var string $PackingType
     */
    protected $PackingType = null;

    /**
     * @var string $Representative
     */
    protected $Representative = null;

    /**
     * @var string $InvoiceNo
     */
    protected $InvoiceNo = null;

    /**
     * @var string $ContractId
     */
    protected $ContractId = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getDocument_no()
    {
      return $this->document_no;
    }

    /**
     * @param string $document_no
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getPostedDocumentNo()
    {
      return $this->PostedDocumentNo;
    }

    /**
     * @param string $PostedDocumentNo
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setPostedDocumentNo($PostedDocumentNo)
    {
      $this->PostedDocumentNo = $PostedDocumentNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTNN()
    {
      return $this->TNN;
    }

    /**
     * @param string $TNN
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setTNN($TNN)
    {
      $this->TNN = $TNN;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrderDate()
    {
      return $this->OrderDate;
    }

    /**
     * @param string $OrderDate
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setOrderDate($OrderDate)
    {
      $this->OrderDate = $OrderDate;
      return $this;
    }

    /**
     * @return string
     */
    public function getManager()
    {
      return $this->Manager;
    }

    /**
     * @param string $Manager
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setManager($Manager)
    {
      $this->Manager = $Manager;
      return $this;
    }

    /**
     * @return string
     */
    public function getContact()
    {
      return $this->Contact;
    }

    /**
     * @param string $Contact
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setContact($Contact)
    {
      $this->Contact = $Contact;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipmentMethod()
    {
      return $this->ShipmentMethod;
    }

    /**
     * @param string $ShipmentMethod
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setShipmentMethod($ShipmentMethod)
    {
      $this->ShipmentMethod = $ShipmentMethod;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipmentMethodCode()
    {
      return $this->ShipmentMethodCode;
    }

    /**
     * @param string $ShipmentMethodCode
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setShipmentMethodCode($ShipmentMethodCode)
    {
      $this->ShipmentMethodCode = $ShipmentMethodCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipmentDate()
    {
      return $this->ShipmentDate;
    }

    /**
     * @param string $ShipmentDate
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setShipmentDate($ShipmentDate)
    {
      $this->ShipmentDate = $ShipmentDate;
      return $this;
    }

    /**
     * @return string
     */
    public function getActualShipmentDate()
    {
      return $this->ActualShipmentDate;
    }

    /**
     * @param string $ActualShipmentDate
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setActualShipmentDate($ActualShipmentDate)
    {
      $this->ActualShipmentDate = $ActualShipmentDate;
      return $this;
    }

    /**
     * @return string
     */
    public function getCounterpartyClient()
    {
      return $this->CounterpartyClient;
    }

    /**
     * @param string $CounterpartyClient
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setCounterpartyClient($CounterpartyClient)
    {
      $this->CounterpartyClient = $CounterpartyClient;
      return $this;
    }

    /**
     * @return string
     */
    public function getCounterpartyClientCode()
    {
      return $this->CounterpartyClientCode;
    }

    /**
     * @param string $CounterpartyClientCode
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setCounterpartyClientCode($CounterpartyClientCode)
    {
      $this->CounterpartyClientCode = $CounterpartyClientCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getShippingAgent()
    {
      return $this->ShippingAgent;
    }

    /**
     * @param string $ShippingAgent
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setShippingAgent($ShippingAgent)
    {
      $this->ShippingAgent = $ShippingAgent;
      return $this;
    }

    /**
     * @return string
     */
    public function getShippingAgentCode()
    {
      return $this->ShippingAgentCode;
    }

    /**
     * @param string $ShippingAgentCode
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setShippingAgentCode($ShippingAgentCode)
    {
      $this->ShippingAgentCode = $ShippingAgentCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndCustomer()
    {
      return $this->EndCustomer;
    }

    /**
     * @param string $EndCustomer
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setEndCustomer($EndCustomer)
    {
      $this->EndCustomer = $EndCustomer;
      return $this;
    }

    /**
     * @return string
     */
    public function getPostingDescription()
    {
      return $this->PostingDescription;
    }

    /**
     * @param string $PostingDescription
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setPostingDescription($PostingDescription)
    {
      $this->PostingDescription = $PostingDescription;
      return $this;
    }

    /**
     * @return string
     */
    public function getWeight()
    {
      return $this->Weight;
    }

    /**
     * @param string $Weight
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setWeight($Weight)
    {
      $this->Weight = $Weight;
      return $this;
    }

    /**
     * @return float
     */
    public function getVolume()
    {
      return $this->Volume;
    }

    /**
     * @param float $Volume
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setVolume($Volume)
    {
      $this->Volume = $Volume;
      return $this;
    }

    /**
     * @return float
     */
    public function getAmount()
    {
      return $this->Amount;
    }

    /**
     * @param float $Amount
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setAmount($Amount)
    {
      $this->Amount = $Amount;
      return $this;
    }

    /**
     * @return float
     */
    public function getAmountRUR()
    {
      return $this->AmountRUR;
    }

    /**
     * @param float $AmountRUR
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setAmountRUR($AmountRUR)
    {
      $this->AmountRUR = $AmountRUR;
      return $this;
    }

    /**
     * @return string
     */
    public function getWillDeleteTomorrow()
    {
      return $this->WillDeleteTomorrow;
    }

    /**
     * @param string $WillDeleteTomorrow
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setWillDeleteTomorrow($WillDeleteTomorrow)
    {
      $this->WillDeleteTomorrow = $WillDeleteTomorrow;
      return $this;
    }

    /**
     * @return string
     */
    public function getStatus()
    {
      return $this->Status;
    }

    /**
     * @param string $Status
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setStatus($Status)
    {
      $this->Status = $Status;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndPointCity()
    {
      return $this->EndPointCity;
    }

    /**
     * @param string $EndPointCity
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setEndPointCity($EndPointCity)
    {
      $this->EndPointCity = $EndPointCity;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndPointAdress()
    {
      return $this->EndPointAdress;
    }

    /**
     * @param string $EndPointAdress
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setEndPointAdress($EndPointAdress)
    {
      $this->EndPointAdress = $EndPointAdress;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndPointContact()
    {
      return $this->EndPointContact;
    }

    /**
     * @param string $EndPointContact
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setEndPointContact($EndPointContact)
    {
      $this->EndPointContact = $EndPointContact;
      return $this;
    }

    /**
     * @return string
     */
    public function getPackingType()
    {
      return $this->PackingType;
    }

    /**
     * @param string $PackingType
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setPackingType($PackingType)
    {
      $this->PackingType = $PackingType;
      return $this;
    }

    /**
     * @return string
     */
    public function getRepresentative()
    {
      return $this->Representative;
    }

    /**
     * @param string $Representative
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setRepresentative($Representative)
    {
      $this->Representative = $Representative;
      return $this;
    }

    /**
     * @return string
     */
    public function getInvoiceNo()
    {
      return $this->InvoiceNo;
    }

    /**
     * @param string $InvoiceNo
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setInvoiceNo($InvoiceNo)
    {
      $this->InvoiceNo = $InvoiceNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getContractId()
    {
      return $this->ContractId;
    }

    /**
     * @param string $ContractId
     * @return \argilla\modules\merlion\api\wsdlClasses\OrdersListResult
     */
    public function setContractId($ContractId)
    {
      $this->ContractId = $ContractId;
      return $this;
    }

}
