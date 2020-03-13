<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class CommandResult
{

    /**
     * @var int $operation_no
     */
    protected $operation_no = null;

    /**
     * @var string $CreateTime
     */
    protected $CreateTime = null;

    /**
     * @var string $ProcessingTime
     */
    protected $ProcessingTime = null;

    /**
     * @var string $EndingTime
     */
    protected $EndingTime = null;

    /**
     * @var string $ProcessingResult
     */
    protected $ProcessingResult = null;

    /**
     * @var string $DocumentNo
     */
    protected $DocumentNo = null;

    /**
     * @var string $DocumentNo2
     */
    protected $DocumentNo2 = null;

    /**
     * @var string $ProcessingResultComment
     */
    protected $ProcessingResultComment = null;

    /**
     * @var string $ErrorText
     */
    protected $ErrorText = null;

    /**
     * @var string $ProcessingReserved
     */
    protected $ProcessingReserved = null;

    /**
     * @var int $OperationLineNo
     */
    protected $OperationLineNo = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return int
     */
    public function getOperation_no()
    {
      return $this->operation_no;
    }

    /**
     * @param int $operation_no
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setOperation_no($operation_no)
    {
      $this->operation_no = $operation_no;
      return $this;
    }

    /**
     * @return string
     */
    public function getCreateTime()
    {
      return $this->CreateTime;
    }

    /**
     * @param string $CreateTime
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setCreateTime($CreateTime)
    {
      $this->CreateTime = $CreateTime;
      return $this;
    }

    /**
     * @return string
     */
    public function getProcessingTime()
    {
      return $this->ProcessingTime;
    }

    /**
     * @param string $ProcessingTime
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setProcessingTime($ProcessingTime)
    {
      $this->ProcessingTime = $ProcessingTime;
      return $this;
    }

    /**
     * @return string
     */
    public function getEndingTime()
    {
      return $this->EndingTime;
    }

    /**
     * @param string $EndingTime
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setEndingTime($EndingTime)
    {
      $this->EndingTime = $EndingTime;
      return $this;
    }

    /**
     * @return string
     */
    public function getProcessingResult()
    {
      return $this->ProcessingResult;
    }

    /**
     * @param string $ProcessingResult
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setProcessingResult($ProcessingResult)
    {
      $this->ProcessingResult = $ProcessingResult;
      return $this;
    }

    /**
     * @return string
     */
    public function getDocumentNo()
    {
      return $this->DocumentNo;
    }

    /**
     * @param string $DocumentNo
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setDocumentNo($DocumentNo)
    {
      $this->DocumentNo = $DocumentNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getDocumentNo2()
    {
      return $this->DocumentNo2;
    }

    /**
     * @param string $DocumentNo2
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setDocumentNo2($DocumentNo2)
    {
      $this->DocumentNo2 = $DocumentNo2;
      return $this;
    }

    /**
     * @return string
     */
    public function getProcessingResultComment()
    {
      return $this->ProcessingResultComment;
    }

    /**
     * @param string $ProcessingResultComment
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setProcessingResultComment($ProcessingResultComment)
    {
      $this->ProcessingResultComment = $ProcessingResultComment;
      return $this;
    }

    /**
     * @return string
     */
    public function getErrorText()
    {
      return $this->ErrorText;
    }

    /**
     * @param string $ErrorText
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setErrorText($ErrorText)
    {
      $this->ErrorText = $ErrorText;
      return $this;
    }

    /**
     * @return string
     */
    public function getProcessingReserved()
    {
      return $this->ProcessingReserved;
    }

    /**
     * @param string $ProcessingReserved
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setProcessingReserved($ProcessingReserved)
    {
      $this->ProcessingReserved = $ProcessingReserved;
      return $this;
    }

    /**
     * @return int
     */
    public function getOperationLineNo()
    {
      return $this->OperationLineNo;
    }

    /**
     * @param int $OperationLineNo
     * @return \argilla\modules\merlion\api\wsdlClasses\CommandResult
     */
    public function setOperationLineNo($OperationLineNo)
    {
      $this->OperationLineNo = $OperationLineNo;
      return $this;
    }

}
