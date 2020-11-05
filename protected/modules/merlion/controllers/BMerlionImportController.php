<?php
namespace argilla\modules\merlion\controllers;

use argilla\modules\merlion\components\data\TreeDecorator;
use argilla\modules\merlion\components\StructureCollator;
use argilla\modules\merlion\components\MerlionCatalogImport;
use Arr;
use BackendMenuInterface;
use BController;
use StructureTree;
use Utils;
use ViewHelper;
use Yii;

class BMerlionImportController extends BController implements BackendMenuInterface
{
  public $name = 'import';

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'merlionImport',
      'label' => 'Мерлион',
      'url' => '/backend/merlion/merlionImport',
      'active' => false,
      'position' => 500,
      'icon' => ' fa-list-alt'
    ]);
  }

  public function actionIndex()
  {
    $tree = [];
    try
    {
      $import = new MerlionCatalogImport();
      $tree = $import->getTreeWithHistory();
    }
    catch(\Exception $e)
    {
      Yii::app()->user->setFlash('error', "Ошибка. Не удалсь загрузить каталог \n".$e->getMessage());
    }

    $this->render('catalog', [
      'model' =>  new \DummyModel(),
      'tree' => $tree,
      'url' =>  $this->createUrl('collate')
    ]);
  }

  public function actionCollate()
  {
    $assignmentTree = new StructureTree(['partition_id', 'section_id', 'type_id']);
    $structureTree = $assignmentTree->getTree();

    $treeDecorator = new TreeDecorator();
    $treeDecorator->sortTree($structureTree);

    $import = new MerlionCatalogImport();

    if( Yii::app()->request->isPostRequest )
    {
      $import->setSelectedIdList(Yii::app()->request->getPost('merlion'));
    }

    $selectedElementsList = $import->getSelectedElements();

    $this->render('collate', [
      'url' =>  $this->createUrl('import'),
      'selectedElementsList' => $selectedElementsList,
      'structureTree' => $structureTree,
      'oldSelectedCollate' => $import->getOldSelectedCollate()
    ]);
  }

  public function actionImport()
  {
    $import = new MerlionCatalogImport();
    $selectedIdList = $import->getSelectedIdList();
    $collateData = [];
    if( empty($selectedIdList) )
    {
      ViewHelper::showFlash('Категории для импорта не выбранны');
      return;
    }

    if( Yii::app()->request->isPostRequest )
    {
      if( ($postData = Yii::app()->request->getPost('structure')) )
      {
        foreach($postData['partition'] as $merlionCategory => $partitionId)
        {
          $data = ['partition' => $partitionId];
          $data['section'] = Arr::get($postData['section'], $merlionCategory);
          $data['type'] = Arr::get($postData['type'], $merlionCategory);

          $collateData[$merlionCategory] = $data;
        }
        $import->setCollateData($collateData);
      }
    }

    Yii::app()->attachEventHandler('onEndRequest', function ($event) use($import, $selectedIdList) {
      ViewHelper::showFlash('Импорте каталога начался и может занять несколько минут');
      Utils::finishRequest();
      Utils::useDummyLogger();

      $import->import($selectedIdList);
    });

    $this->redirect($this->createUrl('importState'));
  }


  public function actionImportState()
  {
    $this->render('importStatus');
  }

  public function actionRefreshCatalog()
  {
    try
    {
      $import = new MerlionCatalogImport();
      $import->refreshCatalogCache();

      Yii::app()->user->setFlash('success', "Каталог успешно обновлен.");
    }
    catch(\Exception $e)
    {
      Yii::app()->user->setFlash('error', "Ошибка. Не удалсь загрузить каталог \n".$e->getMessage());
    }

    $this->redirect('index');
  }
}