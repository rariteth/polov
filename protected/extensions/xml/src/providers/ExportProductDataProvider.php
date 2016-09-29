<?php

class ExportProductDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $item)
    {
      $xmlElement = call_user_func_array($this->offerHandler, ['data' => $item, 'storage' => $this->storage]);
      if($xmlElement !== false)
        yield $xmlElement;
    }
  }
}