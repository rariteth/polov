<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class ProductContent
{
  /** @var  string */
  public $url;

  /** @var  string */
  public $name;

  /** @var  string */
  public $nameAlternative;

  /** @var  string */
  public $notice;

  /** @var  string */
  public $content;

  /** @var  string */
  public $noticeBrand;

  /**
   * ProductContent constructor.
   *
   * @param $url
   * @param $name
   * @param $nameAlternative
   * @param $notice
   * @param $content
   * @param $noticeBrand
   */
  public function __construct($url, $name, $nameAlternative, $notice, $content, $noticeBrand)
  {
    $this->url = $url;
    $this->name = $name;
    $this->nameAlternative = $nameAlternative;
    $this->notice = $notice;
    $this->content = $content;
    $this->noticeBrand = $noticeBrand;
  }
}