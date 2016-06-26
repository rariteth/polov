<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TestCsvWriterConfig extends AbstractWriterConfig
{
  protected $uniqueAttribute = 'sync_id';

  protected $assignmentStructure = array(
    'partition_id' => 'section_id',
    'type_id' => 'section_id',
  );

  protected $parametersGroupByAssignment = 'section_id';
}