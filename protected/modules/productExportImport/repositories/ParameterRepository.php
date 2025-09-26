<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\Cell;
use argilla\modules\productExportImport\entity\OldParameterList;
use argilla\modules\productExportImport\entity\RowsList;
use argilla\modules\productExportImport\entity\Variant;
use argilla\modules\productExportImport\entity\HeaderItem;
use argilla\modules\productExportImport\formatters\ParameterFormatter;
use Arr;
use CDbCriteria;
use DaoParameter;
use ManyRecordInserter;

class ParameterRepository implements RepositoryInterface
{
  protected $dao;

  protected $table = 'product_param_name';

  protected $formatter;

  public function __construct()
  {
    $this->dao = new DaoParameter();
    $this->formatter = new ParameterFormatter();
  }

  public function saveList(RowsList $rowsList)
  {
      
    $rowsArray = $rowsList->getFilteredRowsList($this->table, [0]);
      
    if(empty($rowsArray[0])) return;  

    $this->format($rowsArray);

    $headerItems = $rowsList->getHeaderConfig()->getColumnConfig()->getParametersHeaderItems();
    $this->checkParameterName($rowsArray);
    $this->checkParameterVariants($rowsArray, $headerItems);
    $this->checkParameter($rowsArray);
	$cityRowId = \Yii::app()->db->commandBuilder->createSqlCommand("SELECT `product_param_name`.`id` FROM `product_param_name` WHERE `key` = 'privyazka_k_gorodam';")->queryAll()[0];
	foreach ($rowsArray as $row) {
		if($productId = $row['id']->getFormattedValue())
		{
			if(isset($row[$cityRowId['id']]))
			{
				$cities = $row[$cityRowId['id']]->getFormattedValue();
				\Yii::app()->db->commandBuilder->createSqlCommand("DELETE FROM `product_city` WHERE `product` = {$productId}")->execute();
				if($cities)
				{
					$cityNames = explode("|", $cities);
					try {
						$str = '';
						foreach ($cityNames as $key => $cityName)
						{
							$str .= "'" . trim($cityName) . "'";
							$array = array_keys($cityNames);
							if(array_pop($array) != $key)
							{
								$str .= ", ";
							}
						}
						$cities = \Yii::app()->db->commandBuilder->createSqlCommand("SELECT `contact`.`id`, `contact`.`name` FROM `contact` WHERE `name` IN(" . $str . ");")->queryAll();
						foreach ($cities as $city)
						{
							\Yii::app()->db->commandBuilder->createSqlCommand("INSERT INTO `product_city` (`product`, `city`) VALUES (" . $productId . ", " . $city['id'] . ");")->execute();
						}
					}catch (\Throwable $exception)
					{
					}
				}
			}
		}
	}
  }

  protected function format($rowsArray)
  {
    $this->formatter->formatRowsArray($rowsArray);
  }

  protected function checkParameterName($arrayRows)
  {
    array_walk($arrayRows, function ($arrayCells) {
      array_walk($arrayCells, function (Cell $cell) {
        if( $cell->getHeaderItem()->isProductId() )
          return;

        if( is_null($cell->getHeaderItem()->getFieldName()) && !empty($cell->getFormattedValue()) )
          $this->createNewParameterName($cell->getHeaderItem());
      });
    });
  }

  /**
   * @param $arrayRows
   * @param HeaderItem[] $headerItems
   */
  protected function checkParameterVariants($arrayRows, $headerItems)
  {
    $variants = $this->getVariants($headerItems);

    $newVariantList = [];
    array_walk($arrayRows, function ($arrayCells) use (&$newVariantList, $variants) {
      array_walk($arrayCells, function (Cell $cell) use (&$newVariantList, $variants) {
        if( $cell->getHeaderItem()->isProductId() )
          return;

        if( $cell->getHeaderItem()->getType() == 'text' )
          return;

        if( empty($cell->getFormattedValue()) )
          return;

        $parameterId = $cell->getHeaderItem()->getFieldName();

        array_walk($cell->getFormattedValue(), function (Variant $variant) use ($parameterId, $variants, &$newVariantList) {

          if( isset($variants[$parameterId][mb_strtolower($variant->getVariantName())]) )
          {
            $variant->setVariantId($variants[$parameterId][mb_strtolower($variant->getVariantName())]);
            return;
          }

          $newVariantList[] = $variant;
        });

      });
    });

    $this->createVariants($newVariantList);

    if(!empty($newVariantList)) //Обновляем списаок выриантов после добавления новых
      $this->getVariants($headerItems, true);
  }

  protected function getVariants($headerItems, $refresh = false)
  {
    static $variantList;

    if( !isset($variantList) || $refresh )
    {
      $parameterNameIdList = array_filter(array_map(function (HeaderItem $item) {
        return $item->getType() == 'text' ? null : $item->getFieldName();
      }, $headerItems));

      $variantsData = $this->dao->getVariantsByAttributes(['param_id' => $parameterNameIdList]);

      $variantList = [];
      array_walk($variantsData, function ($variant) use (&$variantList) {
        $variantList[$variant['param_id']][mb_strtolower($variant['name'])] = $variant['id'];
      });
    }

    return $variantList;
  }

  protected function createVariants($variantsArray)
  {
    $createdVariantList = [];
    array_walk($variantsArray, function (Variant $variant) use (&$createdVariantList) {
      $nameLower = mb_strtolower($variant->getVariantName());

      if( !empty($createdVariantList) && isset($createdVariantList[$variant->getParameterId()][$nameLower]) )
      {
        $variant->setVariantId($createdVariantList[$variant->getParameterId()][$nameLower]);
        return;
      }

      $data = [
        'param_id' => $variant->getParameterId(),
        'name' => $variant->getVariantName()
      ];
      try
      {
        $id = $this->dao->insertVariant($data);
      }
      catch(\Exception $exception)
      {
        throw new \RuntimeException($exception->getMessage().print_r($data));
      }

      $variant->setVariantId($id);
      $createdVariantList[$variant->getParameterId()][$nameLower] = $id;
    });
  }

  protected function checkParameter($arrayRows)
  {
    $oldParametersList = $this->createOldParameterList($arrayRows);

    $writeData = [];

    array_walk($arrayRows, function ($cellsArray) use ($oldParametersList, &$writeData) {
      /** @var Cell[] $cellsArray */
      $idCell = Arr::cut($cellsArray, 'id');
      $productId = $idCell->getFormattedValue();

      array_walk($cellsArray, function (Cell $cell) use (&$writeData, $productId, $oldParametersList) {
        // новый пустой, станый нет
        // новый пустой стары не пустой
        // новый не пустрой, старый пустой
        // список занчений
         $this->createParametersData($writeData, $cell, $productId, $oldParametersList);
      });
    });

    $this->update($writeData);
    $this->deleteOld($oldParametersList->getVariantIdListForDelete());
  }

  protected function update($dataList)
  {
    if( empty($dataList) )
      return;

    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createParameterInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList(array_values($dataList));
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }

  protected function deleteOld($idListForDelete = [])
  {
    if( empty($idListForDelete) )
      return;

    $this->dao->deleteParameters(['id' => $idListForDelete]);
  }

  protected function createParametersData(&$writeData, Cell $cell, $productId, OldParameterList $oldParametersList)
  {
    $parameterId = $cell->getHeaderItem()->getFieldName();

    if($cell->getHeaderItem()->getType() == "text")
    {
      //Вырезаем параметр что бы потом отработало удлание оставшыхся параметров
      $oldData = $oldParametersList->cutTextData($productId, $parameterId);
      $this->createParameterData($writeData, $parameterId, $productId, $cell->getFormattedValue(), $oldData, true);
    }
    else
    {
      //$oldVariantList = $oldParametersList->cutVariantsList($productId, $parameterId);
      array_walk($cell->getFormattedValue(), function (Variant $variant) use(&$writeData, $productId, $oldParametersList) {
        //$oldData = Arr::get($oldVariantList, $variant->getVariantId());
        $oldData = $oldParametersList->cutVariant($productId, $variant);
        $this->createParameterData($writeData, $variant->getParameterId(), $productId, $variant->getVariantId(), $oldData);
      });
    }
  }

  protected function createParameterData(&$writeData, $parameterId, $productId, $value, $oldParameter = null,  $textType = false)
  {
    $data = [
      'product_id' => $productId,
      'param_id' => $parameterId,
      'variant_id' => null,
      'value' => null
    ];

    if( $textType )
      $data['value'] = $value;
    else
    {
      $data['variant_id'] = $value;
    }


    if( $oldParameter )
    {
      $data = DataHelper::getInstance()->mergeColumn($data, $oldParameter);
      if(!$data)
        return;
    }

    // Фильтруем пустые текстрвые параметры
    if( $textType && empty($data['id']) && empty($value) )
      return;

    //фальтр дублей через индекс
    $index = implode('|', $data);

    // to-do: Если данные не поменялись, пропускать
    $writeData[$index] = $data;
  }

  protected function createOldParameterList($arrayRows) :OldParameterList
  {
    $productIdList = array_map(function ($cellRows) {
      /** @var Cell[] $cellRows */
      return $cellRows['id']->getFormattedValue();
    }, $arrayRows);

    return new OldParameterList($this->dao->getParametersByAttributes(['product_id' => $productIdList]));
  }

  protected function createNewParameterName(HeaderItem $headerItem)
  {
    $data = [
      'parent' => 2,
      'name' => $headerItem->getLabel(),
      'visible' => 1
    ];
    $id = $this->dao->insertParameterName($data);
    $headerItem->setFieldName($id);
  }

  public function getParametersNameList($visibleOnly = true): array
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('parent > 1');

    if( $visibleOnly )
      $criteria->addCondition('visible = 1');

    $criteria->order = 'IF(position=0, 1, 0), position ASC';
    $parameterNames = $this->dao->getParametersNameByCriteria($criteria);

    return $parameterNames;
  }

  public function getParametersForExport($parameterNameIdList, $productIdList)
  {
    $data = $this->dao->getParametersByAttributes(['param_id' => $parameterNameIdList, 'product_id' => $productIdList]);

    $variantIdList = [];

    $groupedData = [];
    foreach($data as $datum)
    {
      if( !empty($datum['variant_id']) )
      {
        $variantIdList[$datum['variant_id']] = $datum['variant_id'];
        $groupedData[$datum['product_id']][$datum['param_id']][$datum['variant_id']] = $datum['variant_id'];
      }
      else
      {
        $groupedData[$datum['product_id']][$datum['param_id']]['value'] = $datum['value'];
      }
    }

    $this->setVariants($groupedData, $variantIdList);

    return $groupedData;
  }

  protected function setVariants(&$groupedData, $variantIdList)
  {
    if( empty($variantIdList) )
      return;

    $variantsList = Arr::indexBy($this->dao->getVariantsByAttributes(['id' => $variantIdList]), 'id');

    array_walk($groupedData, function (&$groutedByProductList) use ($variantsList) {
      array_walk($groutedByProductList, function (&$parametersList) use ($variantsList) {
        array_walk($parametersList, function (&$value, $key) use ($variantsList) {
          if( $key == 'value' )
            return;
          $value = Arr::get(Arr::get($variantsList, $key, []), 'name');
        });
      });
    });
  }
}