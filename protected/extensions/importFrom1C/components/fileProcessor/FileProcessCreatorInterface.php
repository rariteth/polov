<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface FileProcessCreatorInterface
{
  /**
   * FileProcessCreatorInterface constructor.
   *
   * @param LogService $logger
   */
  public function __construct($logger);

  public function createFileProcessor($file);
}