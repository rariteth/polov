<?php

class ExportProductDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $item)
      yield call_user_func_array($this->offerHandler, ['data' => $item, 'storage' => $this->storage]);
  }
}