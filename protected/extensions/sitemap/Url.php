<?php
/**
 * Created by PhpStorm.
 * User: ostashev
 * Date: 26.07.18
 * Time: 14:36
 */

namespace argilla\sitemap;


class Url
{
  public const ALWAYS = 'always';
  public const HOURLY = 'hourly';
  public const DAILY = 'daily';
  public const WEEKLY = 'weekly';
  public const MONTHLY = 'monthly';
  public const YEARLY = 'yearly';
  public const NEVER = 'never';

  public const PRIORITY_DEFAULT = 0.5;

  /**
   * @var array valid values for frequency parameter
   */
  public const VALID_FREQUENCIES = [
    self::ALWAYS,
    self::HOURLY,
    self::DAILY,
    self::WEEKLY,
    self::MONTHLY,
    self::YEARLY,
    self::NEVER
  ];

  public $location;

  public $lastModified;

  public $changeFrequency;

  public $priority;

  /**
   * Url constructor.
   *
   * @param $location
   * @param $lastModified
   * @param $changeFrequency
   * @param $priority
   */
  public function __construct($location, $lastModified, $changeFrequency, $priority)
  {
    $this->location = $location;
    $this->lastModified = $lastModified;
    $this->changeFrequency = $changeFrequency;
    $this->priority = $priority;
  }
}