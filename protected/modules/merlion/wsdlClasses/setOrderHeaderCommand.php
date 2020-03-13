<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setOrderHeaderCommand
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var string $shipment_method
     */
    protected $shipment_method = null;

    /**
     * @var string $shipment_date
     */
    protected $shipment_date = null;

    /**
     * @var string $counter_agent
     */
    protected $counter_agent = null;

    /**
     * @var string $shipment_agent
     */
    protected $shipment_agent = null;

    /**
     * @var string $end_customer
     */
    protected $end_customer = null;

    /**
     * @var string $comment
     */
    protected $comment = null;

    /**
     * @var string $representative
     */
    protected $representative = null;

    /**
     * @var int $endpoint_delivery_id
     */
    protected $endpoint_delivery_id = null;

    /**
     * @var string $packing_type
     */
    protected $packing_type = null;

    /**
     * @param string $document_no
     * @param string $shipment_method
     * @param string $shipment_date
     * @param string $counter_agent
     * @param string $shipment_agent
     * @param string $end_customer
     * @param string $comment
     * @param string $representative
     * @param int $endpoint_delivery_id
     * @param string $packing_type
     */
    public function __construct($document_no, $shipment_method, $shipment_date, $counter_agent, $shipment_agent, $end_customer, $comment, $representative, $endpoint_delivery_id, $packing_type)
    {
      $this->document_no = $document_no;
      $this->shipment_method = $shipment_method;
      $this->shipment_date = $shipment_date;
      $this->counter_agent = $counter_agent;
      $this->shipment_agent = $shipment_agent;
      $this->end_customer = $end_customer;
      $this->comment = $comment;
      $this->representative = $representative;
      $this->endpoint_delivery_id = $endpoint_delivery_id;
      $this->packing_type = $packing_type;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipment_method()
    {
      return $this->shipment_method;
    }

    /**
     * @param string $shipment_method
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setShipment_method($shipment_method)
    {
      $this->shipment_method = $shipment_method;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipment_date()
    {
      return $this->shipment_date;
    }

    /**
     * @param string $shipment_date
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setShipment_date($shipment_date)
    {
      $this->shipment_date = $shipment_date;
      return $this;
    }

    /**
     * @return string
     */
    public function getCounter_agent()
    {
      return $this->counter_agent;
    }

    /**
     * @param string $counter_agent
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setCounter_agent($counter_agent)
    {
      $this->counter_agent = $counter_agent;
      return $this;
    }

    /**
     * @return string
     */
    public function getShipment_agent()
    {
      return $this->shipment_agent;
    }

    /**
     * @param string $shipment_agent
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setShipment_agent($shipment_agent)
    {
      $this->shipment_agent = $shipment_agent;
      return $this;
    }

    /**
     * @return string
     */
    public function getEnd_customer()
    {
      return $this->end_customer;
    }

    /**
     * @param string $end_customer
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setEnd_customer($end_customer)
    {
      $this->end_customer = $end_customer;
      return $this;
    }

    /**
     * @return string
     */
    public function getComment()
    {
      return $this->comment;
    }

    /**
     * @param string $comment
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setComment($comment)
    {
      $this->comment = $comment;
      return $this;
    }

    /**
     * @return string
     */
    public function getRepresentative()
    {
      return $this->representative;
    }

    /**
     * @param string $representative
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setRepresentative($representative)
    {
      $this->representative = $representative;
      return $this;
    }

    /**
     * @return int
     */
    public function getEndpoint_delivery_id()
    {
      return $this->endpoint_delivery_id;
    }

    /**
     * @param int $endpoint_delivery_id
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setEndpoint_delivery_id($endpoint_delivery_id)
    {
      $this->endpoint_delivery_id = $endpoint_delivery_id;
      return $this;
    }

    /**
     * @return string
     */
    public function getPacking_type()
    {
      return $this->packing_type;
    }

    /**
     * @param string $packing_type
     * @return \argilla\modules\merlion\api\wsdlClasses\setOrderHeaderCommand
     */
    public function setPacking_type($packing_type)
    {
      $this->packing_type = $packing_type;
      return $this;
    }

}
