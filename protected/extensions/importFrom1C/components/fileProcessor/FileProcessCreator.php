<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FileProcessCreator implements FileProcessCreatorInterface
{
  protected $logger;

  /**
   * FileProcessCreator constructor.
   *
   * @param FileLogManager $logger
   */
  public function __construct($logger)
  {
    $this->logger = $logger;
  }

  /**
   * @param string $file
   *
   * @return AbstractFileProcessor
   * @throws WarningException
   */
  public function createFileProcessor($file)
  {
    $fileName = basename($file);

    if( $this->isImportFile($fileName) )
      return new ImportFileProcessor($this->logger);
    else if( $this->isPricesFile($fileName) )
      return new PricesFileProcessor($this->logger);
    else if( $this->isOffersFile($fileName) )
      return new OffersFileProcessor($this->logger);
    else if( $this->isRestsFile($fileName) )
      return new RestsFileProcessor($this->logger);
    else if( $this->isOrdersFile($fileName) )
      return new OrdersFileProcessor($this->logger);

    throw new WarningException("Не известный файл ".$file);
  }

  private function isImportFile($file)
  {
    return strpos($file, 'import') !== false;
  }

  private function isOffersFile($file)
  {
    return strpos($file, 'offers') !== false ;
  }

  private function isPricesFile($file)
  {
    return strpos($file, 'prices') !== false ;
  }

  private function isRestsFile($file)
  {
    return strpos($file, 'rests') !== false ;
  }

  private function isOrdersFile($file)
  {
    return strpos($file, 'Documents') !== false ;
  }
}