<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\import;

use BackendMenuInterface;
use Yii, BController;
use ViewHelper, Utils;

class ImportController extends BController implements BackendMenuInterface
{
  public $position = 45;

  public $name = 'Импорт';

  public $modelClass = null;

  public $currentGroup = 'content';

  /**
   * @var ImportService
   */
  private $importService;

  public function initMenu()
  {
    Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'import',
      'label' => 'Импорт',
      'url' => '/backend/import',
      'active' => false,
      'position' => 150
    ]);
  }

  /**
   * Привязываем внешний котроллер к модулю, если нужно (не обязательно)
   * @return \CModule|\CWebModule
   */
  public function getModule()
  {
    return Yii::app()->getModule('product');
  }

  public function init()
  {
    $this->importService = new ImportService();
    $this->importService->prepareImport();
    $this->importService->removeFilesAfterImport = true;

    parent::init();
  }

  public function actionIndex()
  {
    $this->render('ext.oboima.src.import.view', []);
  }

  /**
   * @throws \CException
   */
  public function actionStartImportProduct()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Импрорт данных продуктов запущен и может продлится несколько минут');
      Utils::finishRequest();
      Utils::longLife(1440);
      Utils::useDummyLogger();

      $this->importService->importProduct();
    });
    $this->redirectAfterTimeout($this->createUrl('/'.$this->id), 1500);
  }

  /**
   * @throws \CException
   */
  public function actionStartImportCollection()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Импрорт данных коллекий запущен и может продлится несколько минут');
      Utils::finishRequest();
      Utils::longLife(720);
      Utils::useDummyLogger();

      $this->importService->importCollection();
    });

    $this->redirectAfterTimeout($this->createUrl('/'.$this->id), 1500);
  }
}