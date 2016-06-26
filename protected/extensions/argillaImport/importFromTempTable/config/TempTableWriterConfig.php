<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');

class TempTableWriterConfig extends AbstractWriterConfig
{
  protected $uniqueAttribute = 'sync_id';

  protected $assignmentStructure = array(
    'section_id' => 'partition_id',
    'type_id' => 'section_id',
    'collection_id' => 'type_id'
  );

  protected $parametersGroupByAssignment = 'partition_id';
}