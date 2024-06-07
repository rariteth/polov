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

    /**
     * Товарам без главной картинки назначаем оную.
     * @return void
     * @throws CDbException
     * @throws CException
     */
  public function actionFixMissingMainImage()
  {
      // находим картинки товар без main
      $sql = "select t1.id, t1.parent, t1.position from product_img t1
            left join (select t2.id, t2.parent from product_img t2 where t2.type='main') as ij on ij.parent=t1.parent
            where ij.id is null order by position, id";

      $connection = Yii::app()->db;
      $command = $connection->createCommand($sql);
      $rows = $command->queryAll();

      if(!empty($rows)) {
          foreach (Arr::map($rows, 'id', 'id', 'parent') as $parent => $items) {
              // первая будет main
              $items = array_values($items);

              $connection->createCommand("update product_img set type='main', xml=1 where id=".$items[0])->execute();
          }
      }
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