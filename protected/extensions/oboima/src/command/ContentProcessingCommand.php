<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\command;

use argilla\core\reader\Bundle;
use argilla\core\reader\ReaderWithBuffer;
use argilla\import\parameter\dto\JsonDto;
use argilla\import\parameter\JsonFileIterator;

use Yii, Arr, DaoAssociation, DaoProduct, DaoAssignment;

Yii::import('share.helpers.Arr');
Yii::import('share.components.dao.*');

class ContentProcessingCommand extends \CConsoleCommand
{
  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  /**
   * @var DaoAssociation
   */
  protected $daoAssociation;

  public function init()
  {
    parent::init();

    $this->daoProduct = new DaoProduct();
    $this->daoAssociation = new DaoAssociation();
  }

  public function actionLoadCompanions($path = 'f/exchange_1c/catalog/product')
  {
    $this->eachFiles($path);
  }

  /**
   * @throws \CException
   */
  public function actionFixImage()
  {
    $imagePath = realpath(__DIR__.'/../../../../../f/product');

    $table = '{{product_img}}';
    $sql = 'SELECT parent, `type`, COUNT(`type`) FROM  '.$table.' WHERE TYPE =  \'main\'  GROUP BY parent, TYPE HAVING COUNT(`type`) > 1';
    $builder = Yii::app()->db->schema->commandBuilder;
    $command = $builder->createSqlCommand($sql);
    $productIdList = \CHtml::listData($command->queryAll(), 'parent', 'parent');

    $criteria = new \CDbCriteria();
    $criteria->addInCondition('parent', $productIdList);
    $criteria->compare('type', 'main');
    $command = $builder->createFindCommand($table, $criteria);

    //$files = [];
    $images = [];
    foreach($command->queryAll() as $item)
    {
      $images[$item['parent']][$item['name']][$item['id']] = $item;
      //$files[$item['name']] = $item['name'];
    }
    //file_put_contents($imagePath.'/../file.list', implode("\n", $files));


    $deleteNoExists = [];
    $flatList = [];
    foreach($images as $productId => $items)
    {
      foreach($items as $name => $data)
      {
        foreach($data as $id => $datum)
        {
          if( !file_exists($imagePath.'/'.$name) )
          {
            $deleteNoExists[] = Arr::cut($images[$productId][$name], $id)['id'];
          }
          else
          {
            $flatList[$productId][$id] = $datum;
          }
        }
      }
    }

    $deleteList = $deleteNoExists;
    foreach($flatList as $productId => $items)
    {
      $counter = 0;
      foreach(array_reverse($items) as $item)
      {
        if( !$counter++ )
          continue;

        $deleteList[$item['id']] = $item['id'];
      }
    }

    $criteria = new \CDbCriteria();
    $criteria->addInCondition('id', $deleteList);
    $builder->createDeleteCommand($table, $criteria)->execute();

    echo 'Удалено '.count($deleteList).' записей'.PHP_EOL;
  }

  public function actionFixGhostAssignments()
  {
    $builder = Yii::app()->db->schema->commandBuilder;
    $badAssignmentSQL = 'SELECT a.id FROM  `'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE.'` AS a 
      LEFT OUTER JOIN `{{product}}` AS p ON p.id = a.product_id
      WHERE p.id IS NULL';

    $data = $builder->createSqlCommand($badAssignmentSQL)->queryAll();
    $idList = array_map(function ($val){
      return $val['id'];
    }, $data);


    if( empty($idList) )
    {
      echo 'Не коррекрых связей в '.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE.' не найдено'.PHP_EOL;
      return;
    }

    $deleteCriteria = new \CDbCriteria();
    $deleteCriteria->addInCondition('id', $idList);
    $command = $builder->createDeleteCommand(DaoAssignment::PRODUCT_ASSIGNMENT_TABLE, $deleteCriteria);
    $countAffectedRows = $command->execute();

    echo 'Удалено '.$countAffectedRows.' не корректных записей';
  }

  protected function eachFiles($path)
  {
    $jsonFileList = \ImportHelper::getFiles(\ImportHelper::createAbsolutePath($path), ['json'], 0);
    foreach($jsonFileList as $file)
    {
      $this->importFile($file);
    }
  }

  protected function importFile($file)
  {
    $jsonIterator = new JsonFileIterator();
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($jsonIterator->createIterator($file));

    $callable = new \argilla\core\reader\CallableClass();
    $callable->setCallable([$this, 'readItem']);
    $reader->setOnReadCallback($callable);

    $reader->run();
  }

  public function readItem(Bundle $bundle)
  {
    /** @var JsonDto $item */
    foreach($bundle->getItems() as $item)
    {
      if( !empty($item->merged->companion) )
      {
        $productIdList = $item->merged->companion;
        $productIdList[] = $item->merged->oboima_id;
        $checkedProductIdList = $this->getCheckedProductIdList($productIdList);

        if( !isset($checkedProductIdList[$item->merged->oboima_id]) )
          continue;

        Arr::cut($checkedProductIdList, $item->merged->oboima_id);

        $childrenIdList = array_unique(array_filter($item->merged->companion, function ($productId) use ($checkedProductIdList) {
          return isset($checkedProductIdList[$productId]);
        }));

        if( empty($childrenIdList) )
          continue;

        $this->associate($item->merged->oboima_id, $childrenIdList);
      }
    }
  }

  private function getCheckedProductIdList($idList)
  {
    return $this->daoProduct->getProductsByAttributes(['id' => $idList], false, 'id');
  }

  private function associate($parentId, $childrenIdList)
  {
    $insertor = $this->daoAssociation->createInsertor();

    foreach($childrenIdList as $childrenId)
    {
      $data = [
        'src' => 'BProduct',
        'src_id' => $parentId,
        'src_frontend' => 'Product',
        'dst' => 'BProduct',
        'dst_id' => $childrenId,
        'dst_frontend' => 'Product'
      ];
      $insertor->addAttributes($data);
    }

    $insertor->save(true);
  }
}