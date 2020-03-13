<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getLinkedItems
{

    /**
     * @var int $page
     */
    protected $page = null;

    /**
     * @var int $rows_on_page
     */
    protected $rows_on_page = null;

    /**
     * @var int $type_item_id
     */
    protected $type_item_id = null;

    /**
     * @var ArrayOfString $item_id
     */
    protected $item_id = null;

    /**
     * @param int $page
     * @param int $rows_on_page
     * @param int $type_item_id
     * @param ArrayOfString $item_id
     */
    public function __construct($page, $rows_on_page, $type_item_id, $item_id)
    {
      $this->page = $page;
      $this->rows_on_page = $rows_on_page;
      $this->type_item_id = $type_item_id;
      $this->item_id = $item_id;
    }

    /**
     * @return int
     */
    public function getPage()
    {
      return $this->page;
    }

    /**
     * @param int $page
     * @return \argilla\modules\merlion\api\wsdlClasses\getLinkedItems
     */
    public function setPage($page)
    {
      $this->page = $page;
      return $this;
    }

    /**
     * @return int
     */
    public function getRows_on_page()
    {
      return $this->rows_on_page;
    }

    /**
     * @param int $rows_on_page
     * @return \argilla\modules\merlion\api\wsdlClasses\getLinkedItems
     */
    public function setRows_on_page($rows_on_page)
    {
      $this->rows_on_page = $rows_on_page;
      return $this;
    }

    /**
     * @return int
     */
    public function getType_item_id()
    {
      return $this->type_item_id;
    }

    /**
     * @param int $type_item_id
     * @return \argilla\modules\merlion\api\wsdlClasses\getLinkedItems
     */
    public function setType_item_id($type_item_id)
    {
      $this->type_item_id = $type_item_id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getLinkedItems
     */
    public function setItem_id($item_id)
    {
      $this->item_id = $item_id;
      return $this;
    }

}
