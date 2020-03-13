<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsAvail
{

    /**
     * @var string $cat_id
     */
    protected $cat_id = null;

    /**
     * @var string $shipment_method
     */
    protected $shipment_method = null;

    /**
     * @var string $shipment_date
     */
    protected $shipment_date = null;

    /**
     * @var string $only_avail
     */
    protected $only_avail = null;

    /**
     * @var ArrayOfString $item_id
     */
    protected $item_id = null;

    /**
     * @param string $cat_id
     * @param string $shipment_method
     * @param string $shipment_date
     * @param string $only_avail
     * @param ArrayOfString $item_id
     */
    public function __construct($cat_id, $shipment_method, $shipment_date, $only_avail, $item_id)
    {
      $this->cat_id = $cat_id;
      $this->shipment_method = $shipment_method;
      $this->shipment_date = $shipment_date;
      $this->only_avail = $only_avail;
      $this->item_id = $item_id;
    }

    /**
     * @return string
     */
    public function getCat_id()
    {
      return $this->cat_id;
    }

    /**
     * @param string $cat_id
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvail
     */
    public function setCat_id($cat_id)
    {
      $this->cat_id = $cat_id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvail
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvail
     */
    public function setShipment_date($shipment_date)
    {
      $this->shipment_date = $shipment_date;
      return $this;
    }

    /**
     * @return string
     */
    public function getOnly_avail()
    {
      return $this->only_avail;
    }

    /**
     * @param string $only_avail
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvail
     */
    public function setOnly_avail($only_avail)
    {
      $this->only_avail = $only_avail;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getItem_id()
    {
      return $this->item_id;
    }

    /**
     * @param ArrayOfString $item_id
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsAvail
     */
    public function setItem_id($item_id)
    {
      $this->item_id = $item_id;
      return $this;
    }

}
