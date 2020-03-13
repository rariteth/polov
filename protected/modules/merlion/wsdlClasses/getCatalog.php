<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getCatalog
{

    /**
     * @var string $cat_id
     */
    protected $cat_id = null;

    /**
     * @param string $cat_id
     */
    public function __construct($cat_id)
    {
      $this->cat_id = $cat_id;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getCatalog
     */
    public function setCat_id($cat_id)
    {
      $this->cat_id = $cat_id;
      return $this;
    }

}
