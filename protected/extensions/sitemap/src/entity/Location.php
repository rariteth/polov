<?php
namespace argilla\sitemap\entity;

class Location implements LocationInterface
{
  const ALWAYS = 'always';
  const HOURLY = 'hourly';
  const DAILY = 'daily';
  const WEEKLY = 'weekly';
  const MONTHLY = 'monthly';
  const YEARLY = 'yearly';
  const NEVER = 'never';

  const PRIORITY_DEFAULT = 0.5;

  /**
   * @var array valid values for frequency parameter
   */
  public static $validFrequencies = [
    self::ALWAYS,
    self::HOURLY,
    self::DAILY,
    self::WEEKLY,
    self::MONTHLY,
    self::YEARLY,
    self::NEVER
  ];

  /** @var  string */
  protected $location;

  /** @var  \DateTime */
  protected $lastModification;

  /** @var  string */
  protected $changeFrequency;

  /** @var  float */
  protected $priority = self::PRIORITY_DEFAULT;

  public function __construct($location, \DateTime $lastmod = null, $changefreq = null, $priority = null)
  {
    $this->changeLocation($location);
    if ($lastmod !== null) {
      $this->changeLastModification($lastmod);
    }
    if ($changefreq !== null) {
      $this->changeFrequency($changefreq);
    }
    if ($priority !== null) {
      $this->changePriority($priority);
    }
  }

  public function changeLocation($location)
  {
    $this->location = trim($location);
  }

  public function changeLastModification(\DateTime $time = null)
  {
    $this->lastModification = $time;
  }

  public function changeFrequency($freq)
  {
    if(!in_array($freq, static::$validFrequencies)) {
      throw new \DomainException('Не верное значение changefreq');
    }
    $this->changeFrequency= $freq;
  }

  public function changePriority($priority)
  {
    $priority = floatval($priority);
    if($priority < 0 || $priority > 1) {
      throw new \DomainException('Не верное значение priority');
    }
    $this->priority = $priority;
  }

  /**
   * @return string
   */
  public function getLocation()
  {
    return $this->location;
  }

  /**
   * @return \DateTime
   */
  public function getLastModification()
  {
    return $this->lastModification->getTimestamp();
  }

  /**
   * @return string
   */
  public function getChangeFrequency()
  {
    return $this->changeFrequency;
  }

  /**
   * @return float
   */
  public function getPriority()
  {
    return $this->priority;
  }
}