<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromTempTable.ImportFromTempTable');
Yii::import('frontend.extensions.argillaImport.importFromCsv.ImportFromCsv');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.ImportImageFromCsv');
Yii::import('frontend.extensions.argillaImport.importOfferFromCsv.ImportOffersFromCsv');
Yii::import('frontend.extensions.argillaImport.importPriceAndRemainderFromTempTable.ImportPriceAndRemainderFromTempTable');
Yii::import('frontend.extensions.argillaImport.importAssociation.ImportAssociation');

class ImportCreator implements ImportCreatorInterface
{
  const FROM_TEMPORARY_TABLES = 'temporaryTables';

  const FROM_CSV = 'csv';

  const IMAGE_BY_CSV = 'imageByCsv';

  const OFFER_FROM_CSV = 'offerFromCsv';

  const NEWS_FROM_CSV = 'newsFromCsv';

  const PRICE_AND_REMAINDER_TABLES = 'priceAndRemainderTemporaryTables';

  const ASSOCIATION_FROM_CSV = 'associationFromCsv';

  /**
   * @param InterfaceImportConfig $config
   *
   * @return CsvImport|CsvImportImage|ImportFromTempTable|ImportOffersFromCsv
   * @throws CException
   */
  public function creteImport(InterfaceImportConfig $config)
  {
    $import = null;

    switch($config->getImportType())
    {
      case self::FROM_TEMPORARY_TABLES:
        $import = new ImportFromTempTable();
      break;

      case self::FROM_CSV:
        $import = new ImportFromCsv();
      break;

      case self::IMAGE_BY_CSV:
        $import = new ImportImageFromCsv();
      break;

      case self::OFFER_FROM_CSV:
        $import = new ImportOffersFromCsv();
      break;

      case self::NEWS_FROM_CSV:
        $import = new ImportNewsFromCsv();
        break;

      case self::PRICE_AND_REMAINDER_TABLES:
        $import = new ImportPriceAndRemainderFromTempTable();
      break;

      case self::ASSOCIATION_FROM_CSV:
        $import = new ImportAssociation();
        break;
    }

    if( is_null($import) )
      throw new CException("Ошибка! Не известный тип импорта ".$config->getImportType());

    $import->setConfig($config);

    return $import;
  }
}