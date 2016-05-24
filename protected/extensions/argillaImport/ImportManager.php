<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.*');
Yii::import('frontend.extensions.argillaImport.components.interfaces.*');
Yii::import('frontend.extensions.argillaImport.components.abstracts.*');
Yii::import('frontend.extensions.argillaImport.imports.*');
Yii::import('frontend.extensions.argillaImport.imports.aggregate.*');
Yii::import('frontend.extensions.argillaImport.imports.base.*');

Yii::import('frontend.extensions.argillaImport.exceptions.*');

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