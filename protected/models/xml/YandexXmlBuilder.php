<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class YandexXmlBuilder extends CComponent
{
  /** @var string  */
  public $charset = 'utf-8';

  /** @var  string где будет храниться xml документ */
  public $file;

  /** @var int время жизни кэша */
  public $cacheDuration = 86400;

  /** @var  bool перегенерировать файл */
  public $force = false;

  /** @var  YmlWriter */
  public $writer;

  /** @var  array */
  public $categories;

  /** @var  array */
  public $offers;

  public function buildXml()
  {
    $this->writer->writeHeader();
    $this->writer->writeElements([
      ['name' => 'name', 'value' => 'Sportiv'],
      ['name' => 'company', 'value' => 'Sportiv'],
      ['name' => 'url', 'value' => 'http://www.sportiv.ru/'],
      [
        'name' => 'currencies',
        'value' => [
          ['name' => 'currency', 'attributes' => ['id' => 'RUR', 'rate' => '1']],
        ]
      ],
      [
        'name' => 'delivery-options',
        'value' => [
          ['name' => 'option', 'attributes' => ['cost' => 0, 'days' => '1-2', 'order-before' => 16]],
          ['name' => 'option', 'attributes' => ['cost' => 400, 'days' => '1-2', 'order-before' => 16]],
        ]
      ],
    ]);

    $this->writer->writeCategories($this->categories);
    $this->writer->writeOffers($this->offers);
    $this->writer->writeFooter();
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