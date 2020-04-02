<?php

namespace argilla\core\grid;

use argilla\core\grid\abstracts\ImportGridInterface;
use Exception;

class ImportGridFacade implements ImportGridInterface
{
  /** @var \CGridView | ImportGridTrait */
  private $gridView;

  public function __construct(\CGridView $gridView)
  {
    $this->gridView = $gridView;
  }

  public function run(): string
  {
    ob_start();
    ob_implicit_flush(false);
    try
    {
      $this->gridView->run();
    }
    catch(Exception $e)
    {
      ob_end_clean();
      throw $e;
    }
    return ob_get_clean();
  }

  public function import()
  {
    $this->gridView->saveToFile(true);
    $this->gridView->run();
  }

  public function download()
  {
    $file = $this->gridView->getImportFilePath();

    if( !file_exists($file) )
    {
      \Yii::app()->user->setFlash('error', 'Файл для не создан.');
      exit;
    }

    // сбрасываем буфер вывода PHP, чтобы избежать переполнения памяти выделенной под скрипт
    // если этого не сделать файл будет читаться в память полностью!
    if( ob_get_level() )
    {
      ob_end_clean();
    }

    $fileDate = date( "Ydm_His", filemtime($file) );
    $fileNameArray = explode('.', basename($file));
    $fileName = $fileNameArray[0].$fileDate.'.'.$fileNameArray[1];
    // заставляем браузер показать окно сохранения файла
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.$fileName);
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: '.filesize($file));
    // читаем файл и отправляем его пользователю
    readfile($file);
    exit;
  }


}