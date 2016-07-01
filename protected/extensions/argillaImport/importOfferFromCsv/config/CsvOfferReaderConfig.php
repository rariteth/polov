<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.reader.config.AbstractReaderConfig');

class CsvOfferReaderConfig extends AbstractReaderConfig
{
  protected $importDirectory = 'f/import_offers_csv';

  /**
   * @var int $headerRowIndex - индекс заголовка (нуменация начинается с 1)
   */
  protected $headerRowIndex = 1;

  /**
   * @var int $skipTopRowAmount - количество попушенних строк с начала файла
   */
  protected $skipTopRowAmount = 1;

  protected $csvDelimiter = ';';
}