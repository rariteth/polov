<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsPropertiesSectionsResult
{

    /**
     * @var int $id
     */
    protected $id = null;

    /**
     * @var string $name
     */
    protected $name = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return int
     */
    public function getId()
    {
      return $this->id;
    }

    /**
     * @param int $id
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesSectionsResult
     */
    public function setId($id)
    {
      $this->id = $id;
      return $this;
    }

    /**
     * @return string
     */
    public function getName()
    {
      return $this->name;
    }

    /**
     * @param string $name
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesSectionsResult
     */
    public function setName($name)
    {
      $this->name = $name;
      return $this;
    }

}
