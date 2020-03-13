<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class CatalogResult
{

    /**
     * @var string $ID
     */
    protected $ID = null;

    /**
     * @var string $ID_PARENT
     */
    protected $ID_PARENT = null;

    /**
     * @var string $Description
     */
    protected $Description = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getID()
    {
      return $this->ID;
    }

    /**
     * @param string $ID
     * @return \argilla\modules\merlion\api\wsdlClasses\CatalogResult
     */
    public function setID($ID)
    {
      $this->ID = $ID;
      return $this;
    }

    /**
     * @return string
     */
    public function getID_PARENT()
    {
      return $this->ID_PARENT;
    }

    /**
     * @param string $ID_PARENT
     * @return \argilla\modules\merlion\api\wsdlClasses\CatalogResult
     */
    public function setID_PARENT($ID_PARENT)
    {
      $this->ID_PARENT = $ID_PARENT;
      return $this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
      return $this->Description;
    }

    /**
     * @param string $Description
     * @return \argilla\modules\merlion\api\wsdlClasses\CatalogResult
     */
    public function setDescription($Description)
    {
      $this->Description = $Description;
      return $this;
    }

}
