<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class unsetSignOrderCommand
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @param string $document_no
     */
    public function __construct($document_no)
    {
      $this->document_no = $document_no;
    }

    /**
     * @return string
     */
    public function getDocument_no()
    {
      return $this->document_no;
    }

    /**
     * @param string $document_no
     * @return \argilla\modules\merlion\api\wsdlClasses\unsetSignOrderCommand
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

}
