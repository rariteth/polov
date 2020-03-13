<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsBarcodes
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
     * @param string $cat_id
     * @param ArrayOfString $item_id
     */
    public function __construct($cat_id, $item_id)
    {
      $this->cat_id = $cat_id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsBarcodes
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsBarcodes
     */
    public function setItem_id($item_id)
    {
      $this->item_id = $item_id;
      return $this;
    }

}
