<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class GoogleXmlBuilder extends CComponent
{
  /** @var string  */
  public $charset = 'utf-8';

  /** @var  string где будет храниться xml документ */
  public $file;

  /** @var int время жизни кэша */
  public $cacheDuration = 86400;

  /** @var  bool перегенерировать файл */
  public $force = false;

  /** @var  BaseXmlWriter */
  public $writer;
 
  /** @var  array */
  public $offers;

  public function buildXml()
  {
    $this->writer->openMemory();
    $this->writer->setIndent(true);
    $this->writer->startDocument('1.0', 'utf-8');
    $this->writer->startElement('feed');
    $this->writer->writeAttributes(['version' => '0.3', 'xmlns' => 'http://purl.org/atom/ns#', 'xmlns:g' => 'http://base.google.com/ns/1.0']);
    $this->writer->writeElement('title', 'Sportiv.ru');
    $this->writer->writeElement('link', null, ['href' => Yii::app()->createAbsoluteUrl('xmlExport/index', ['id' => 'google']), 'rel' => 'alternate', 'type' => 'text/html']);
    $this->writer->writeElement('modified', date(DateTime::ATOM));
    $this->writer->writeElement('id', 1);

    $this->writer->writeElements($this->offers);

    $this->writer->endElement();
    $this->saveToFile($this->writer->outputMemory(true));
  }

  public function init()
  {
    if($this->force || !$this->isFileExist() || $this->isCacheExperied())
    {
      $this->buildXml();
    }
  }

  public function render()
  {
    header('Content-Type: application/xml; charset='.$this->charset);
    header('Content-Length: ' . filesize($this->getFilePath()));
    readfile($this->getFilePath());
  }

  /**
   * Проверяет истекло ли время кэширования файла
   * @return bool
   */
  public function isCacheExperied()
  {
    $modify = time() - filemtime($this->getFilePath());
    return $modify > $this->cacheDuration;
  }

  /**
   * @return bool
   */
  public function isFileExist()
  {
    return file_exists($this->getFilePath());
  }

  /**
   * Возвращает полный путь к файлу
   * @return string
   */
  public function getFilePath()
  {
    return Yii::getPathOfAlias('frontend') . '/../f/xml/' . $this->file . '.xml';
  }

  /**
   * Сохраняет содержимое $content в файл
   * @param $content
   * @return void
   */
  public function saveToFile($content)
  {
    $file = $this->getFilePath();
    $dir = pathinfo($file, PATHINFO_DIRNAME);
    if (!file_exists($dir)) {
      mkdir($dir);
      chmod($dir, 0775);
    }
    file_put_contents($file, $content);
    chmod($file, 0775);
  }
}