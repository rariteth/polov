<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TemporaryTableImport extends AbstractImport
{
  public function run()
  {
    $this->logger->log("Импорти из временных таблиц");
  }

  protected function createWriter()
  {
    $this->logger->log("createWriter");
  }

  protected function createAggregator()
  {
    $this->logger->log("createAggregator");
  }

  protected function createReader()
  {
    $this->logger->log("createReader");
  }
}