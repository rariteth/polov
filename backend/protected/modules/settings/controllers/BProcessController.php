<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BProcessController extends BController
{
  public $name = 'Процесс';

  public $position = 9999;

  public $showInMenu = false;

  public function actionIndex()
  {
    $data = $this->getProcessInfo();

    echo json_encode($data);
  }

  private function getProcessInfo()
  {
    $data = [];
    $files = CFileHelper::findFiles(Yii::getPathOfAlias('frontend.runtime'), ['fileTypes' => ['status'], 'level' => 0]);
    foreach($files as $file)
    {
      $name = basename($file, '.status');
      $data[$name] = unserialize(file_get_contents($file));
    }

    return $data;
  }
}