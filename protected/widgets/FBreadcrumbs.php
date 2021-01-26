<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 */

use argilla\core\jsonLd\Breadcrumb;

Yii::import('zii.widgets.CBreadcrumbs');

class FBreadcrumbs extends CBreadcrumbs
{
  public $separator = '';

  public $homeLink;

  public $encodeLabel = false;

  public $enableJsonLd = true;

  public $positionStep = 1;

  /**
   * @var
   */
  public $homeLinkJsonLd;

  public function init()
  {
    $this->tagName = 'ul';
    $this->activeLinkTemplate = '<li><a href="{url}" title="{label}">{label}</a></li>';
    $this->inactiveLinkTemplate = '<li>{label}</li>';
    $this->homeLink = '<li><a href=" '.Yii::app()->homeUrl.'" title="Главная">Главная</a></li>';

    $this->homeLinkJsonLd = new Breadcrumb();
    $this->homeLinkJsonLd->setName('Главная');
    $this->homeLinkJsonLd->setItem(Yii::app()->homeUrl);
    $this->homeLinkJsonLd->setPosition(1);

    $this->registerJsonLd();
  }

  public function run()
  {
    if( empty($this->links) )
      return;

    $definedLinks = $this->links;

    echo CHtml::openTag($this->tagName, $this->htmlOptions)."\n";
    $links = array();
    if( $this->homeLink === null )
      $definedLinks = array(Yii::t('zii', 'Home') => Yii::app()->homeUrl) + $definedLinks;
    elseif( $this->homeLink !== false )
      $links[] = $this->homeLink;
    foreach($definedLinks as $label => $url)
    {
      if( is_string($label) || is_array($url) )
        $links[] = strtr($this->activeLinkTemplate, array(
          '{url}' => $this->fixUrl($url),
          '{label}' => $this->encodeLabel ? CHtml::encode($label) : $label,
        ));
      else
        $links[] = str_replace('{label}', $this->encodeLabel ? CHtml::encode($url) : $url, $this->inactiveLinkTemplate);
    }
    echo implode($this->separator, $links);
    echo CHtml::closeTag($this->tagName);
  }


  protected function fixUrl($url)
  {
    if( is_array($url)&&count($url) ==1&&isset($url[0]) )
      return $url[0];

    return CHtml::normalizeUrl($url);
  }

  private function registerJsonLd()
  {
    if( $this->enableJsonLd )
    {
      $breadcrumbList = new \argilla\core\jsonLd\BreadcrumbList();
      $breadcrumbList->addItem($this->homeLinkJsonLd);

      $position = 1;
      foreach($this->links as $name => $link)
      {
        $position += $this->positionStep;

        if( is_numeric($name) && !is_array($link) )
        {
          $breadcrumbList->addItem(
            (new Breadcrumb())
              ->setName($link)
              ->setPosition($position)
              ->setItem(Yii::app()->controller->getCurrentAbsoluteUrl())
          );
        }
        else
        {
          $breadcrumbList->addItem(
            (new Breadcrumb())
              ->setName($name)
              ->setPosition($position)
              ->setItem(Yii::app()->request->hostInfo.CHtml::normalizeUrl($link))
          );
        }
      }

      \argilla\core\jsonLd\Jsonld::register($breadcrumbList);
    }
  }


}
