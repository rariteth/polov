<?php
class ImageCommand extends CConsoleCommand
{
  public function actionRecreateResizeProductImages()
  {
    Yii::import('backend.modules.product.ProductModuleConfig');
    $productModuleConfig = ProductModuleConfig::getInstance();
    $productModule = $productModuleConfig->getModule();
    $resizeConfigArray = $productModule->getThumbsSettings()['product'];
    $this->deleteOldResize($resizeConfigArray);
    $this->createNewResize($productModule, $resizeConfigArray);
  }

    /**
     * Нарезка отсутствующих тубм.
     * @return void
     * @throws CException
     */
  public function actionResizeMissingProductImages()
  {
    Yii::import('backend.modules.product.ProductModuleConfig');
    $productModuleConfig = ProductModuleConfig::getInstance();
    $productModule = $productModuleConfig->getModule();
    $resizeConfigArray = $productModule->getThumbsSettings()['product'];

    $this->createMissingResize($productModule, $resizeConfigArray);
  }

  private function createNewResize($productModule, $resizeConfigArray)
  {
    $resizeManager = new \argilla\core\image\ResizeManager();
    $resizeManager->createTemplateFromArray($resizeConfigArray);
    $resizeManager->setOutputPath($productModule->getUploadPath());

    foreach($this->getIterator() as $item)
    {
      try
      {
        $fileName = $this->getImagePath($item);
        $resizeManager->createCommandList([$fileName]);
        $resizeManager->make();
      }
      catch(Exception $e)
      {

      }
    }
  }

  private function deleteOldResize($resizeList)
  {
    foreach($this->getIterator() as $item)
    {
      try
      {

        foreach($resizeList as $prefix => $sizes)
        {
          if( $prefix == 'origin' )
            continue;

          $fileName = $this->getImagePath($item, $prefix.'_');
          if( file_exists($fileName) )
            unlink($fileName);
        }
      }
      catch(Exception $e)
      {

      }
    }
  }

  private function getImagePath($fileName, $prefix = '')
  {
    return GlobalConfig::instance()->rootPath.'/f/product/'.$prefix.$fileName;
  }

  private function getIterator()
  {
    Yii::import('frontend.share.components.SqlIterator');

    $iterator = new SqlIterator(new CDbCriteria(), '{{product_img}}', 500);
    foreach($iterator as $item)
    {
      yield $item['name'];
    }
  }

    private function createMissingResize(ProductModule $productModule, $resizeConfigArray)
    {
        $resizeManager = new \argilla\core\image\ResizeManager();
        $resizeManager->createTemplateFromArray($resizeConfigArray);
//    $resizeManager->setOutputPath($productModule->getUploadPath()); // неверная папка
        $resizeManager->setOutputPath(GlobalConfig::instance()->rootPath.'/f/product/');

        foreach ($this->getIterator() as $item) {
            try {
                $needResize = false;

                foreach ($resizeManager->getTemplate() as $template) {
                    if(($prefix = $template->getPrefix()) && !file_exists($this->getImagePath($item, $prefix))) {
                        $needResize = true;
                        break;
                    }
                }

                if ($needResize) {
                    $fileName = $this->getImagePath($item);
                    $resizeManager->createCommandList([$fileName]);
                }

                $resizeManager->make();
            } catch (Exception $e) {

            }
        }
    }
}