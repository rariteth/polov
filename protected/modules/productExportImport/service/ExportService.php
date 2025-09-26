<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\buffer\Buffer;
use argilla\core\csv\CsvBuilder;

use argilla\modules\productExportImport\entity\HeaderItem;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use argilla\modules\productExportImport\repositories\ParameterOfferRepository;
use argilla\modules\productExportImport\repositories\ProductRepository;
use argilla\modules\productExportImport\repositories\OfferRepository;
use Arr;
use CDbCriteria;
use DaoProduct;
use DaoProductImage;
use Yii;

class ExportService extends AbstractService
{
  protected $parameterRepository;

  protected $productRepository;

  protected $offerRepository;

  protected $exportCriteria;

  public function __construct()
  {
    parent::__construct();
    $this->parameterRepository = new ParameterRepository();
    $this->parameterOfferRepository = new ParameterOfferRepository();
    $this->productRepository = new ProductRepository();
    $this->offerRepository = new OfferRepository();
    $this->exportCriteria = new CDbCriteria();
  }

  /**
   * @param mixed $exportCriteria
   *
   * @return ExportService
   */
  public function setExportCriteria(CDbCriteria $exportCriteria)
  {
    $this->exportCriteria = $exportCriteria;

    return $this;
  }

  public function setColumnConfigVar($name,$value)
  {
    $this->columnConfig->$name = $value;

    return $this;
  }


  public function setExportFields($fieldList)
  {

   $this->columnConfig->setColumnCriteria($fieldList);

    return $this;
  }

  public function export()
  {
    $this->columnConfig->validateUniqueFields();
    $iterator = $this->createIterator();
    $this->createCsv($iterator,$this->columnConfig->only_products);

  }

  protected function createCsv($iterator,$only_products)
  {
    $csvBuilder = new CsvBuilder($this->getCsvConfig());
    $csvBuilder->setFilePermission(0777);
    $csvBuilder->create();

    $rowDataBuffer = new Buffer(500);
    $rowDataBuffer->setOnFullEventHandler(function ($data) use ($csvBuilder) {
      $csvBuilder->writePartData($data);
    });

    $rowDataBuffer->add($this->columnConfig->getFullHeaderItems());
    foreach($iterator as $item)
    {
		$citiyIds = \Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_city`.`city` FROM `product_city` WHERE `product` = {$item['0']};")->queryAll();
		$str = "";
		foreach ($citiyIds as $index => $citiyId)
		{
			$str .= "'{$citiyId['city']}'";
			$array = array_keys($citiyIds);
			if(array_pop($array) != $index)
			{
				$str .= ", ";
			}
		}
		if($str)
		{
			$citiesNames = \Yii::app()->db->commandBuilder->createSqlCommand("SELECT `contact`.`name` FROM `contact` WHERE `id` IN ({$str});")->queryAll();
			$item[175] = implode("|", array_column($citiesNames, 'name'));
		}

		$rowDataBuffer->add($item);

       if(!$only_products) {

           $iterator2 = $this->createIteratorOffer([$item[0]]);

           foreach($iterator2 as $item2) $rowDataBuffer->add($item2);
       }
    }

    $rowDataBuffer->raiseEventOnFull();
  }

  protected function createIterator()
  {
    $criteria = $this->exportCriteria;
    $headerItems = $this->columnConfig->getProductsHeaderItems();

    /*$criteria->select = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);*/

    $iterator = $this->productRepository->createIterator($criteria, 500);

    $iterator->attachEventHandler('onFetchData', function (\CEvent $event) use($headerItems) {
      /** @var \SqlIterator $sqlIterator */
      $sqlIterator = $event->sender;
      $productsData = $sqlIterator->getDataProvider()->getData();

      $this->fillDataWithImages($productsData);

      $rowsList = [];
      $this->createRows($rowsList, $headerItems, $productsData);

      $productIdList = array_keys(Arr::indexBy($productsData, 'id'));

      if($this->columnConfig->only_sections) $this->setSectionsData($productIdList, $rowsList);
        else $this->setAssignmentsData($productIdList, $rowsList);
      $this->satParametersData($productIdList, $rowsList);

     foreach($rowsList as $key => $row)
      {
        $this->normalizeRow($rowsList[$key]);
        $this->setRelatedValue($rowsList[$key]);
      }

      $sqlIterator->customData=$rowsList;
    });


    foreach($iterator as $item)
    {
     yield $iterator->customData[$item['id']];
    }
  }


  protected function createIteratorOffer($productIdList)
  {

    $criteria = new \CDbCriteria();
    $criteria->addInCondition('product_id', $productIdList);
    $iterator = $this->offerRepository->createIterator($criteria, 500);

    $headerItems = $this->columnConfig->getProductsHeaderItems();

    $iterator->attachEventHandler('onFetchData', function (\CEvent $event) use($headerItems) {
      /** @var \SqlIterator $sqlIterator */
      $sqlIterator = $event->sender;
      $offersData = $sqlIterator->getDataProvider()->getData();
      $rowsList = [];
      $this->createRows($rowsList, $headerItems, $offersData);

      $offerIdList = array_keys(Arr::indexBy($offersData, 'id'));
      $this->satParametersDataOffer($offerIdList, $rowsList);

     foreach($rowsList as $key => $row)
      {
        $this->normalizeRow($rowsList[$key]);
      }
     $sqlIterator->customData=$rowsList;
    });


    foreach($iterator as $item)
    {
     yield $iterator->customData[$item['id']];
    }

  }


  protected function normalizeRow(&$row)
  {
    $maxColumnIndex = max(array_keys($row));

    for($i = 0; $i < $maxColumnIndex; $i++)
    {
      if( !isset($row[$i]) )
        $row[$i] = '';
    }
    ksort($row);
  }

/*
  protected function setProductsData(&$rowsList)
  {
    $daoProduct = new DaoProduct();
    $criteria = new CDbCriteria();

    $headerItems = $this->columnConfig->getProductsHeaderItems();
    $criteria->select = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);
    //$criteria->limit = 30;

    $productsData = $daoProduct->getProductsByCriteria($criteria);
    $this->createRows($rowsList, $headerItems, $productsData);
    return array_keys(Arr::indexBy($productsData, 'id'));
  }
*/

  /**
   * @param $rowsList
   * @param HeaderItem[] $headerItems
   * @param $dataList
   * @param string $uniqueIdField
   */
  protected function createRows(&$rowsList, array $headerItems, $dataList, $uniqueIdField = 'id')
  {
    array_walk($dataList, function (array $dataItem) use (&$rowsList, $headerItems, $dataList, $uniqueIdField) {
      array_walk($headerItems, function (HeaderItem $headerItem) use (&$rowsList, $dataItem, $uniqueIdField) {
        $id = Arr::get($dataItem, $uniqueIdField);
        $rowsList[$id][$headerItem->getColumnIndex()] = Arr::get($dataItem, $headerItem->getFieldName(), '');
      });
    });
  }

  protected function setAssignmentsData($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getAssignmentsHeaderItems()) )
      return [];

    $filedList = [];
    $structure = [];
    array_walk($headerItems, function (HeaderItem $headerItem) use(&$filedList, &$structure) {
      $filedList[] = $headerItem->getFieldName();
      $structure[] = \AssignmentHelper::fieldToType($headerItem->getFieldName());
    });

/*     array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);*/

     $img = array_search( 'images', $filedList);

    if($img) {
        Arr::cut($filedList, $img);
    }

    $img = array_search( 'images', $structure);

    if($img) {
        Arr::cut($structure, $img);
    }


      $daoStructure = new \DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->select = array_merge(['product_id'], $filedList);
    $criteria->addInCondition('product_id', $productIdList);
    $criteria->compare('default_select', 1);

    $assignmentsData = $daoStructure->getAssignmentsRaw($criteria);

    static $structureData;
    if( !isset($structureData) )
      $structureData = $daoStructure->getStructureList($structure);

    foreach($assignmentsData as $index => $item)
    {
      foreach($item as $fieldName => $cell)
      {
        if( $fieldName == 'product_id' )
        {
          continue;
        }
        $structureType = \AssignmentHelper::fieldToType($fieldName);
        $assignmentsData[$index][$fieldName] = Arr::get(Arr::get($structureData, $structureType, [$structureType => '']), $cell, ['name' => ''])['name'];
      }
    }

    $imgKey = null;

    foreach ($headerItems as $k => $headerItem) {
        if($headerItem->getFieldName() == 'images') {
            $imgKey = $k;
            break;
        }
    }

    foreach ($assignmentsData as &$datum) {
        $datum['images'] = isset($rowsList[$datum['product_id']], $rowsList[$datum['product_id']][$imgKey]) ? $rowsList[$datum['product_id']][$imgKey] : '';
    }

    $this->createRows($rowsList, $headerItems, $assignmentsData, 'product_id');
  }


  protected function setSectionsData($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getAssignmentsHeaderItems()) )
      return [];

    $daoStructure = new \DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->select = ['product_id','default_select','section_id'];
    $criteria->addInCondition('product_id', $productIdList);
    //$criteria->compare('default_select', 1);

    $assignmentsData = $daoStructure->getAssignmentsRaw($criteria);
    //var_dump($assignmentsData);

    foreach($assignmentsData as $item)
    {
        $groupAassignmentsData[$item['product_id']][] = $item;
    }
    //var_dump($groupAassignmentsData);

    foreach($groupAassignmentsData as $productId => $sections)
    {
      $index=0;
      $sectionsId=[];
      foreach($sections as $item)
      {
        $index++;
        if($item['section_id']>0) $sectionsId[$item['default_select']==1?0:$index] = $item['section_id'];
      }

      ksort($sectionsId);
      $sectionsId =join(',',$sectionsId);
      $newAssignmentsData[]= ['product_id'=>$productId,'section_id'=>$sectionsId];
    }
    //var_dump($newAssignmentsData);

    $this->createRows($rowsList, $headerItems, $newAssignmentsData, 'product_id');
  }



  protected function satParametersData($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getParametersHeaderItems()) )
      return [];

    $parameterNameIdList = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);

//    $img = array_search( 'images', $parameterNameIdList);
//
//    if($img) {
//        Arr::cut($parameterNameIdList, $img);
//    }

    $gropedParametersList = $this->parameterRepository->getParametersForExport($parameterNameIdList, $productIdList);

    array_walk($rowsList, function (&$row, $productId) use ($headerItems, $gropedParametersList) {
      if(!($productParams = Arr::get($gropedParametersList, $productId)))
        return;

      array_walk($headerItems, function (HeaderItem $headerItem) use(&$row, $productParams) {

        //проеверить есть ли символ разделителя в значениях исли есть, выдать ошибку или предупрежление в лог
        if($valueList = Arr::get($productParams, $headerItem->getFieldName()))
          $row[$headerItem->getColumnIndex()] = implode($headerItem->getDelimiter(), $valueList);

      });
    });
  }


  protected function satParametersDataOffer($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getParametersHeaderItems()) )
      return [];

    $parameterNameIdList = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);

    $gropedParametersList = $this->parameterOfferRepository->getParametersForExport($parameterNameIdList, $productIdList);


    array_walk($rowsList, function (&$row, $productId) use ($headerItems, $gropedParametersList) {
      if(!($productParams = Arr::get($gropedParametersList, $productId)))
        return;

      array_walk($headerItems, function (HeaderItem $headerItem) use(&$row, $productParams) {

        //проеверить есть ли символ разделителя в значениях исли есть, выдать ошибку или предупрежление в лог
        if($valueList = Arr::get($productParams, $headerItem->getFieldName()))
          $row[$headerItem->getColumnIndex()] = implode($headerItem->getDelimiter(), $valueList);

      });
    });
  }

  protected function setRelatedValue(array &$row)
  {
    $headerItems = $this->columnConfig->getFullHeaderItems();

    array_walk($headerItems, function (HeaderItem $headerItem) use(&$row) {

      if(!$relatedField = $headerItem->getRelatedField($headerItem->getFieldName()))
        return;

      $row[$headerItem->getColumnIndex()] = $relatedField->getValue($row[$headerItem->getColumnIndex()]);
    });
  }

    protected function fillDataWithImages(array &$productsData)
    {
        $pIds = array_keys(Arr::indexBy($productsData, 'id'));

        $dao = new DaoProductImage();
        $data = $dao->getImagesByAttributes(['parent' => $pIds]);

        $path = Yii::app()->getModule('product')->getUploadUrl();

        foreach ($productsData as &$productsDatum) {
            $pImages = [];

            foreach($data as $datum)
            {
                if($datum['parent'] == $productsDatum['id']) {
                    $pImages[] = $path.$datum['name'];
                }
            }

            $productsDatum['images'] = implode('|', $pImages);
        }
    }
}