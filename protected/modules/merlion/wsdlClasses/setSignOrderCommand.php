<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class setSignOrderCommand
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var int $sign_type
     */
    protected $sign_type = null;

    /**
     * @param string $document_no
     * @param int $sign_type
     */
    public function __construct($document_no, $sign_type)
    {
      $this->document_no = $document_no;
      $this->sign_type = $sign_type;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\setSignOrderCommand
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

    /**
     * @return int
     */
    public function getSign_type()
    {
      return $this->sign_type;
    }

    /**
     * @param int $sign_type
     * @return \argilla\modules\merlion\api\wsdlClasses\setSignOrderCommand
     */
    public function setSign_type($sign_type)
    {
      $this->sign_type = $sign_type;
      return $this;
    }

}
