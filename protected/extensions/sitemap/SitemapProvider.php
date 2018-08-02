<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 02.08.18
 * Time: 11:27
 */

namespace argilla\sitemap;


class SitemapProvider extends \CComponent
{
  /** @var string */
  public $charset = 'utf-8';

  /** @var  string где будет храниться xml документ */
  public $fileName;

  /** @var int время жизни кэша */
  public $cacheDuration = 86400;

  /** @var  bool перегенерировать файл */
  public $force = false;

  /** @var callable */
  private $builder;

  public function setBuilder(callable $builder): self
  {
    $this->builder = $builder;

    return $this;
  }

  public function init(): void
  {
    if( $this->force || !$this->isFileExist() || $this->isCacheExperied() )
      \call_user_func_array($this->builder, ['provider' => $this]);
  }

  public function render(): void
  {
    header('Content-Type: application/xml; charset='.$this->charset);
    header('Content-Length: '.filesize($this->fileName));
    readfile($this->fileName);
  }

  /**
   * Проверяет истекло ли время кэширования файла
   * @return bool
   */
  private function isCacheExperied(): bool
  {
    $modify = time() - filemtime($this->fileName);

    return $modify > $this->cacheDuration;
  }

  /**
   * @return bool
   */
  private function isFileExist(): bool
  {
    return file_exists($this->fileName);
  }
}
