<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.writer.config.AbstractWriterConfig');

class ProductWriterConfig extends AbstractWriterConfig
{
  /**
   * @var AbstractWriterConfig
   */
  protected $offerWriterConfig;


  public function setOfferWriterConfig(AbstractWriterConfig $offerWriterConfig)
  {
    $this->offerWriterConfig = $offerWriterConfig;
  }

  /**
   * @return AbstractWriterConfig
   */
  public function getOfferWriterConfig()
  {
    return $this->offerWriterConfig;
  }
}