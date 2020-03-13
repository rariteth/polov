<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getItemsPropertiesSections
{

    /**
     * @var string $id
     */
    protected $id = null;

    /**
     * @param string $id
     */
    public function __construct($id)
    {
      $this->id = $id;
    }

    /**
     * @return string
     */
    public function getId()
    {
      return $this->id;
    }

    /**
     * @param string $id
     * @return \argilla\modules\merlion\api\wsdlClasses\getItemsPropertiesSections
     */
    public function setId($id)
    {
      $this->id = $id;
      return $this;
    }

}
