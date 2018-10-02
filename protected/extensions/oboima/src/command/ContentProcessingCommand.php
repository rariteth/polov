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

use Yii, Arr;
Yii::import('share.helpers.Arr');

class ContentProcessingCommand extends \CConsoleCommand
{
  /**
   * @var \DaoProduct
   */
  protected $daoProduct;

  /**
   * @var \DaoAssociation
   */
  protected $daoAssociation;

  public function __construct(string $name, \CConsoleCommandRunner $runner)
  {
    parent::__construct($name, $runner);

    $this->daoProduct = new \DaoProduct();
    $this->daoAssociation = new \DaoAssociation();
  }

  public function actionLoadCompanions($path = 'f/exchange_1c/catalog/product')
  {
    $this->eachFiles($path);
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

        $childrenIdList = array_unique(array_filter($item->merged->companion, function($productId) use($checkedProductIdList) {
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