<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsImagesResult
{

    /**
     * @var string $No
     */
    protected $No = null;

    /**
     * @var string $ViewType
     */
    protected $ViewType = null;

    /**
     * @var string $SizeType
     */
    protected $SizeType = null;

    /**
     * @var string $FileName
     */
    protected $FileName = null;

    /**
     * @var string $Created
     */
    protected $Created = null;

    /**
     * @var int $Size
     */
    protected $Size = null;

    /**
     * @var int $Width
     */
    protected $Width = null;

    /**
     * @var int $Height
     */
    protected $Height = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getNo()
    {
      return $this->No;
    }

    /**
     * @param string $No
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setNo($No)
    {
      $this->No = $No;
      return $this;
    }

    /**
     * @return string
     */
    public function getViewType()
    {
      return $this->ViewType;
    }

    /**
     * @param string $ViewType
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setViewType($ViewType)
    {
      $this->ViewType = $ViewType;
      return $this;
    }

    /**
     * @return string
     */
    public function getSizeType()
    {
      return $this->SizeType;
    }

    /**
     * @param string $SizeType
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setSizeType($SizeType)
    {
      $this->SizeType = $SizeType;
      return $this;
    }

    /**
     * @return string
     */
    public function getFileName()
    {
      return $this->FileName;
    }

    /**
     * @param string $FileName
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setFileName($FileName)
    {
      $this->FileName = $FileName;
      return $this;
    }

    /**
     * @return string
     */
    public function getCreated()
    {
      return $this->Created;
    }

    /**
     * @param string $Created
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setCreated($Created)
    {
      $this->Created = $Created;
      return $this;
    }

    /**
     * @return int
     */
    public function getSize()
    {
      return $this->Size;
    }

    /**
     * @param int $Size
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setSize($Size)
    {
      $this->Size = $Size;
      return $this;
    }

    /**
     * @return int
     */
    public function getWidth()
    {
      return $this->Width;
    }

    /**
     * @param int $Width
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setWidth($Width)
    {
      $this->Width = $Width;
      return $this;
    }

    /**
     * @return int
     */
    public function getHeight()
    {
      return $this->Height;
    }

    /**
     * @param int $Height
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsImagesResult
     */
    public function setHeight($Height)
    {
      $this->Height = $Height;
      return $this;
    }

}
