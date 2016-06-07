<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ImportCreator implements ImportCreatorInterface
{
  const FROM_TEMPORARY_TABLES = 'temporaryTables';

  const FROM_CSV = 'csv';

  const IMAGE_BY_CSV = 'imageByCsv';

  /**
   * @param InterfaceImportConfig $config
   *
   * @return CsvImport|CsvImportImage|ImportFromTempTable
   * @throws CException
   * @internal AbstractImport $import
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
        $import = new CsvImportImage();
      break;
    }

    if( is_null($import) )
      throw new CException("Ошибка! Не известный тип импорта ".$config->getImportType());

    $import->setConfig($config);

    return $import;
  }
}