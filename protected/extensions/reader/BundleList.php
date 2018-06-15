<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\reader;

class BundleList
{
  private $bundleList;

  public function addBundle(Bundle $bundle)
  {
    $this->bundleList[] = $bundle;
  }

  public function getAll()
  {
    return $this->bundleList;
  }

  public function get($property)
  {
    return array_filter($this->getAll(), function (Bundle $bundle) use ($property) {
      return $bundle->is($property);
    });
  }

  public function count()
  {
    return count($this->bundleList);
  }
}