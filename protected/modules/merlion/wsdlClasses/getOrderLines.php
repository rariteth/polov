<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class getOrderLines
{

    /**
     * @var string $document_no
     */
    protected $document_no = null;

    /**
     * @var string $details
     */
    protected $details = null;

    /**
     * @param string $document_no
     * @param string $details
     */
    public function __construct($document_no, $details)
    {
      $this->document_no = $document_no;
      $this->details = $details;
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
     * @return \argilla\modules\merlion\api\wsdlClasses\getOrderLines
     */
    public function setDocument_no($document_no)
    {
      $this->document_no = $document_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getDetails()
    {
      return $this->details;
    }

    /**
     * @param string $details
     * @return \argilla\modules\merlion\api\wsdlClasses\getOrderLines
     */
    public function setDetails($details)
    {
      $this->details = $details;
      return $this;
    }

}
