<?php

namespace argilla\modules\merlion\api\wsdlClasses;

class ItemsBarcodesResult
{

    /**
     * @var string $ItemNo
     */
    protected $ItemNo = null;

    /**
     * @var string $UnitOfMeasure
     */
    protected $UnitOfMeasure = null;

    /**
     * @var string $Barcode
     */
    protected $Barcode = null;

    /**
     * @var int $Checked
     */
    protected $Checked = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getItemNo()
    {
      return $this->ItemNo;
    }

    /**
     * @param string $ItemNo
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsBarcodesResult
     */
    public function setItemNo($ItemNo)
    {
      $this->ItemNo = $ItemNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getUnitOfMeasure()
    {
      return $this->UnitOfMeasure;
    }

    /**
     * @param string $UnitOfMeasure
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsBarcodesResult
     */
    public function setUnitOfMeasure($UnitOfMeasure)
    {
      $this->UnitOfMeasure = $UnitOfMeasure;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarcode()
    {
      return $this->Barcode;
    }

    /**
     * @param string $Barcode
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsBarcodesResult
     */
    public function setBarcode($Barcode)
    {
      $this->Barcode = $Barcode;
      return $this;
    }

    /**
     * @return int
     */
    public function getChecked()
    {
      return $this->Checked;
    }

    /**
     * @param int $Checked
     * @return \argilla\modules\merlion\api\wsdlClasses\ItemsBarcodesResult
     */
    public function setChecked($Checked)
    {
      $this->Checked = $Checked;
      return $this;
    }

}
