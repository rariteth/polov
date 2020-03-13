<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class helloWorld
{

    /**
     * @var string $name
     */
    protected $name = null;

    /**
     * @param string $name
     */
    public function __construct($name)
    {
      $this->name = $name;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\helloWorld
     */
    public function setName($name)
    {
      $this->name = $name;
      return $this;
    }

}
