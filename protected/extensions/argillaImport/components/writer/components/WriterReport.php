<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class WriterReport extends AbstractLogClass
{
  protected $addRecords = 0;

  protected $updateRecords = 0;

  protected $deleteRecords = 0;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
  }

  public function increaseAddRecords()
  {
    $this->addRecords++;
  }

  public function increaseUpdateRecords()
  {
    $this->updateRecords++;
  }

  public function increaseDeleteRecords()
  {
    $this->deleteRecords++;
  }

  public function showReport()
  {
    $this->logger->log('Записей сознано: '.$this->addRecords);
    $this->logger->log('Записей обновлено: '.$this->updateRecords);
    $this->logger->log('Записей удалено: '.$this->deleteRecords);
  }
}