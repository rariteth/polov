<?php
namespace argilla\sitemap\entity;

interface LocationInterface
{
  public function getLocation();

  public function getLastModification();

  public function getChangeFrequency();

  public function getPriority();
}