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
   * @param string $type
   *
   * @return CsvImport|CsvImportImage|TemporaryTableImport
   * @throws CException
   */
  public function creteImport($type)
  {
    switch($type)
    {
      case self::FROM_TEMPORARY_TABLES:
        return new TemporaryTableImport();
      break;

      case self::FROM_CSV:
        return new CsvImport();
      break;

      case self::IMAGE_BY_CSV:
        return new CsvImportImage();
      break;
    }

    throw new CException("Ошибка! Не известный тип импорта ".$type);
  }
}