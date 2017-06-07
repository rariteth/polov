<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.news
 */
class NewsModule extends BModule
{
  public $defaultController = 'BNews';

  public $name = 'Новости';

  public $enabled = false;

  public function getThumbsSettings()
  {
    return [
      'news' => [
        'origin' => [4500, 4500],
        'big' => [1928, 1215],
        'pre' => [518, 328],
      ],
    ];
  }

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }
}