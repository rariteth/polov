<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.exceptions.*');
Yii::import('frontend.extensions.argillaImport.components.*');
Yii::import('frontend.extensions.argillaImport.components.base.*');
Yii::import('frontend.extensions.argillaImport.components.base.logClass.*');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.*');

Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.components.aggregate.*');
Yii::import('frontend.extensions.argillaImport.components.aggregator.*');
Yii::import('frontend.extensions.argillaImport.components.aggregator.config.*');
Yii::import('frontend.extensions.argillaImport.components.reader.*');
Yii::import('frontend.extensions.argillaImport.components.writer.*');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');
Yii::import('frontend.extensions.argillaImport.components.writer.components.*');

Yii::import('frontend.extensions.argillaImport.importFromTempTable.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.config.*');
Yii::import('frontend.extensions.argillaImport.importFromTempTable.components.*');

Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.behaviors.dao.*');

class ImportManager implements ImportManagerInterface
{
  /**
   * @var ImportCreatorInterface
   */
  private $importCreator;

  /**
   * @var ImportInterface
   */
  private $import;

  private $logger;

  public function __construct($logger = null)
  {
    $this->logger = $logger;
    $this->importCreator = new ImportCreator();
  }

  public function createImport($type)
  {
    $this->import = $this->importCreator->creteImport($type);
  }

  public function run()
  {
    $this->import->init($this->logger);
    $this->import->run();
  }
}