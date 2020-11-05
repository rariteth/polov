<?php

namespace argilla\modules\merlion\components;

use argilla\core\csv\CsvBuilder;
use argilla\core\csv\CsvConfig;
use argilla\core\process\Process;
use argilla\modules\merlion\api\wsdlClasses\CatalogResult;
use argilla\modules\merlion\api\wsdlClasses\ItemsPropertiesSectionsResult;
use argilla\modules\merlion\CategoryList;
use argilla\modules\merlion\components\data\TreeDecorator;
use argilla\modules\merlion\components\imageLoader\ImageLoader;
use argilla\modules\merlion\components\import\image\ImageImport;
use argilla\modules\merlion\components\import\ImportAllInsertOnly;
use argilla\modules\merlion\components\import\parameter\ParameterImport;
use argilla\modules\merlion\components\import\product\ProductImport;
use StructureTree;
use Yii;

class MerlionCatalogImport
{
  protected $api;

  /** @var \CCache */
  protected $cache;

  protected $cacheKey = 'merlionCatalog';

  protected $treeDecorator;

  /** @var \DaoCommon */
  protected $dao;

  protected $sructureCollatort;

  public function __construct()
  {
    $this->api = MerlionApiFactory::create();
    $this->cache = new \CFileCache();
    $this->cache->cachePath = Yii::app()->runtimePath;
    $this->treeDecorator = new TreeDecorator();
    $this->dao = new \DaoCommon('merlion_import');

    $this->createCollator([]);
  }

  protected function createCollator($collateData = [])
  {
    if( empty($collateData) )
     $collateData = $this->cache->get('merlionCollation')===false ? [] : $this->cache->get('merlionCollation');
    else
      $this->cache->set('merlionCollation', $collateData);

    $this->sructureCollatort = new StructureCollator($collateData);
  }

  /**
   * @return CatalogResult[]
   */
  public function getCachedCatalog(): array
  {
    if( $catalog = $this->getCatalogFromCache() )
      return $catalog;

    $this->refreshCatalogCache();

    return $this->getCatalogFromCache();
  }

  public function getTree(): array
  {
    return $this->treeDecorator->getTree($this->getCachedCatalog());
  }

  public function getTreeWithHistory(): array
  {
    $catalog = $this->getCachedCatalog();
    $history = \Arr::indexBy($this->dao->getAll(), 'id');

    $assignmentTree = new StructureTree(['partition_id', 'section_id', 'type_id']);
    $structureTree = $assignmentTree->getTree();

    $tree = $this->treeDecorator->getTree($catalog);

    $this->treeDecorator->walkRecursive($tree, function ($element) {
      $element['data'] = [
        'data-id' => $element['id'],
        'data-parent' => $element['parent']['id']
      ];
    });

    foreach($history as $id => $item)
    {
      if( $element = $this->treeDecorator->findInTreeByAttribute('id', $id, $tree) )
      {
        $data = \DateTime::createFromFormat('Y-m-d H:i:s', $item['update_at']);
        $element['description']['date'] = $data->format('H:i:s d.m.Y');
        $element['class'] = 'field-merlion';
        $collate = !empty($item['json_data']) ? \Arr::get(json_decode($item['json_data'], true), 'structureCollate', []) : [];
        $element['description']['path'] = $this->getStructureName($collate, $structureTree);
      }
    }

    return $tree;
  }

  public function refreshCatalogCache(): void
  {
    $catalog = $this->api->getCatalog();

    $this->cache->set($this->cacheKey, $catalog);
  }

  public function setSelectedIdList($selectedIdList)
  {
    $this->cache->set('merlionSelectedIdList', $selectedIdList);
  }

  public function getSelectedIdList(): array
  {
    $selectedIdList = $this->cache->get('merlionSelectedIdList');

    return is_bool($selectedIdList) ? [] : $this->getFlatSelectedIdList($selectedIdList);
  }

  public function setCollateData($collateData)
  {
    $this->createCollator($collateData);
  }

  public function getSelectedElements()
  {
    $selectedIdList = $this->getSelectedIdList();

    return array_filter($this->treeDecorator->getList($this->getCachedCatalog()), function (\ArrayObject $item) use ($selectedIdList) {
      return array_search($item['id'], $selectedIdList) !== false;
    });
  }

  public function treeToCsv($file = '/f/csv/merlion_catalog.csv')
  {
    $config = new CsvConfig();
    $config->setFilePath(\GlobalConfig::instance()->rootPath.$file);
    $config->setDelimiter(';');

    $csv = new CsvBuilder($config);
    $csv->create();

    $data = [];

    foreach($this->getTree() as $item)
    {
      if( empty($item['children']) )
      {
        $data[] = [$item['text']];
      }
      else
      {
        foreach($item['children'] as $item1)
        {
          if( empty($item1['children']) )
          {
            $data[] = [$item['text'], $item1['text']];
          }
          else
          {
            foreach($item1['children'] as $item2)
            {
              $data[] = [$item['text'], $item1['text'], $item2['text']];
            }
          }
        }
      }
    }

    $csv->writePartData($data);
  }

  public function import($catalogIdList = [])
  {
    \Utils::longLife(1440);

    $import = new ImportAllInsertOnly();
    $import->setCategoryIdList($catalogIdList);
    $import->setStructureCollator($this->sructureCollatort);
    $import->run();

    $this->saveHistory($catalogIdList);
  }

  public function getOldSelectedCollate()
  {
    $list = $this->getSelectedIdList();
    $data = $this->dao->getAll(['id' => $list]);

    $oldSelectedCollate = [];
    foreach($data as $item)
    {
      $jsonData = !empty($item['json_data']) ? json_decode($item['json_data'], true) : [];

      if( $structureCollate = \Arr::get($jsonData, 'structureCollate') )
        $oldSelectedCollate[$item['id']] = $structureCollate;
    }
    return $oldSelectedCollate;
  }

  protected function saveHistory($catalogIdList)
  {
    $collateList = $this->sructureCollatort->getCollateIdList();

    foreach($catalogIdList as $categoryId)
    {
      $collate = \Arr::get($collateList, $categoryId, []);

      $this->dao->insertOrUpdate(['id' => $categoryId], [
        'update_at' => (new \DateTime)->format('Y-m-d H:i:s'),
        'json_data' => json_encode(['structureCollate' => $collate])
      ]);
    }
  }

  protected function getFlatSelectedIdList($selectedIdList): array
  {
    $selectedDataList = [];
    array_walk_recursive($selectedIdList, function ($value) use(&$selectedDataList) {
      $selectedDataList[] = $value;
    });
    return $selectedDataList;
  }

  protected function getCatalogFromCache(): ?array
  {
    $catalog =  $this->cache->get($this->cacheKey);

    return is_bool($catalog) ? null : $catalog;
  }

  protected function getStructureName($data, $tree)
  {
    if( empty($data) )
      return null;

    $nameArray = [];
    $indexArray = [];
    foreach($data as $structure => $id)
    {
      if( empty($id) )
        break;
      $indexArray[] = $structure.$id;
      $index = implode('_', $indexArray);
      if( $element = $this->treeDecorator->findInTreeByIndex($index, $tree) )
        $nameArray[] = $element['text'];
    }

    return implode('->', $nameArray);
  }
}
