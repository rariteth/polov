<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsProperties
{

    /**
     * @var string $cat_id
     */
    protected $cat_id = null;

    /**
     * @var ArrayOfString $item_id
     */
    protected $item_id = null;

    /**
     * @var int $page
     */
    protected $page = null;

    /**
     * @var int $rows_on_page
     */
    protected $rows_on_page = null;

    /**
     * @var string $last_time_change
     */
    protected $last_time_change = null;

    /**
     * @param string $cat_id
     * @param ArrayOfString $item_id
     * @param int $page
     * @param int $rows_on_page
     * @param string $last_time_change
     */
    public function __construct($cat_id, $item_id, $page, $rows_on_page, $last_time_change)
    {
      $this->cat_id = $cat_id;
      $this->item_id = $item_id;
      $this->page = $page;
      $this->rows_on_page = $rows_on_page;
      $this->last_time_change = $last_time_change;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsProperties
     */
    public function setCat_id($cat_id)
    {
      $this->cat_id = $cat_id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsProperties
     */
    public function setItem_id($item_id)
    {
      $this->item_id = $item_id;
      return $this;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsProperties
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsProperties
     */
    public function setRows_on_page($rows_on_page)
    {
      $this->rows_on_page = $rows_on_page;
      return $this;
    }

    /**
     * @return string
     */
    public function getLast_time_change()
    {
      return $this->last_time_change;
    }

    /**
     * @param string $last_time_change
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsProperties
     */
    public function setLast_time_change($last_time_change)
    {
      $this->last_time_change = $last_time_change;
      return $this;
    }

}
