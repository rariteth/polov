<?php
/**
 * @author Alexandr Kolobkov <kolobkov@shogo.ru>, Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.seo
 */

class SeoModule extends BModule
{
  public $defaultController = 'BRobots';

  public $group = 'seo';

  public $name = 'Seo';

  public function getMenuControllers()
  {
    return array(
      'BMeta' => array(
        'label' => 'Мета теги',
        'menu' => array('BMetaRoute', 'BMetaMask'),
        'itemOptions' => array('class' => 'seopanel'),
        'icon' => 'fa-flask',
      ),
      'BCanonical' => array(
        'label' => 'Канонические ссылки',
        'menu' => array('BCanonical'),
        'itemOptions' => array('class' => 'seopanel'),
        'icon' => 'fa-random',
      ),
      'BCounters' => array(
        'label' => 'Счетчики',
        'menu' => array('BCounters'),
        'itemOptions' => array('class' => 'counters'),
        'icon' => 'fa-code',
      ),
      'BLinkBlock' => array(
        'label' => 'Ссылочный блок',
        'menu' => array('BLinkBlock'),
        'itemOptions' => array('class' => 'linksblock'),
        'icon' => 'fa-trademark',
      ),
      'BLink' => array(
        'label' => 'Каталог ссылок',
        'menu' => array('BLink', 'BLinkSection'),
        'itemOptions' => array('class' => 'links'),
        'icon' => 'fa-link',
      ),
      'BRedirects' => array(
        'label' => 'Редиректы',
        'menu' => array('BRedirect'),
        'itemOptions' => array('class' => 'redirect'),
        'icon' => 'fa-retweet',
      ),
      'BSitemap' => array(
        'label' => 'SitemapXML',
        'menu' => array('BSitemap', 'BSitemapExclusion'),
        'itemOptions' => array('class' => 'sitemap'),
        'icon' => 'fa-sitemap',
      ),
      'BRobots' => array(
        'label' => 'Robots.txt',
        'menu' => array('BRobots'),
        'itemOptions' => array('class' => 'robots'),
        'icon' => 'fa-file-text-o',
      ),
      'BSitemapMenu' => array(
        'label' => 'Карта сайта по ссылкам',
        'menu' => array('BSitemapMenu'),
        'itemOptions' => array('class' => 'sitemapmenu'),
        'icon' => 'fa-sitemap',
      ),
    );
  }
  
}
