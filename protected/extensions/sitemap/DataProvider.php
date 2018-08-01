<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 17:04
 */

namespace argilla\sitemap;

use CUrlManager;
use DateTime;

class DataProvider
{
  private $urlManager;

  /**
   * UrlDataProvider constructor.
   *
   * @param $urlManager
   */
  public function __construct(CUrlManager $urlManager)
  {
    $this->urlManager = $urlManager;
  }


  /**
   * @return iterable | Url[]
   */
  public function getData(): iterable
  {
    yield $this->url(['index/index']);

  }

  private function url(
    array $route,
    ?DateTime $lastModified = null,
    $changeFrequency = Url::WEEKLY,
    $priority = 0.9
  ): Url
  {
    $location = $this->urlManager->createUrl(array_shift($route), $route);
    return new Url(
      $location,
      $lastModified ? $lastModified->format('U') : $this->getDefaultLastModified()->format('U'),
      $changeFrequency,
      $priority
    );
  }

  private function getDefaultLastModified(): DateTime
  {
    return (new DateTime())->setTime(12, 0, 0);
  }
}