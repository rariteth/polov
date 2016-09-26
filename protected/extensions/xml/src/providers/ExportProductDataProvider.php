<?php

class ExportProductDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $item)
    {
      $pid = $item['id'];
      foreach($this->fetch as $key => $fetch)
      {
        $item[$key] = $this->getForProduct($key, $pid);
      }
      yield call_user_func_array($this->offerHandler, ['data' => $item, 'storage' => $this->storage]);
    }
  }
}