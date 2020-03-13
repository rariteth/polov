<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setLinkedItems
{

    /**
     * @var string $item_id
     */
    protected $item_id = null;

    /**
     * @var string $custitem_id
     */
    protected $custitem_id = null;

    /**
     * @var string $custitem_name
     */
    protected $custitem_name = null;

    /**
     * @param string $item_id
     * @param string $custitem_id
     * @param string $custitem_name
     */
    public function __construct($item_id, $custitem_id, $custitem_name)
    {
      $this->item_id = $item_id;
      $this->custitem_id = $custitem_id;
      $this->custitem_name = $custitem_name;
    }

    /**
     * @return string
     */
    public function getItem_id()
    {
      return $this->item_id;
    }

    /**
     * @param string $item_id
     * @return \argilla\modules\merlion\api\wsdlClasses\setLinkedItems
     */
    public function setItem_id($item_id)
    {
      $this->item_id = $item_id;
      return $this;
    }

    /**
     * @return string
     */
    public function getCustitem_id()
    {
      return $this->custitem_id;
    }

    /**
     * @param string $custitem_id
     * @return \argilla\modules\merlion\api\wsdlClasses\setLinkedItems
     */
    public function setCustitem_id($custitem_id)
    {
      $this->custitem_id = $custitem_id;
      return $this;
    }

    /**
     * @return string
     */
    public function getCustitem_name()
    {
      return $this->custitem_name;
    }

    /**
     * @param string $custitem_name
     * @return \argilla\modules\merlion\api\wsdlClasses\setLinkedItems
     */
    public function setCustitem_name($custitem_name)
    {
      $this->custitem_name = $custitem_name;
      return $this;
    }

}
