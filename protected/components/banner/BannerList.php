<?php
class BannerList
{
  protected $elements;

  public function __construct(array $banners)
  {
    foreach($banners as $banner)
    {
      $this->setElement($banner->group, $banner);
    }
  }

  /**
   * @param $group
   *
   * @return Banner|null
   */
  public function getElement($group)
  {
    return Arr::reset($this->getElements($group));
  }

  /**
   * @param $group
   *
   * @return Banner[]|[]
   */
  public function getElements($group)
  {
    return Arr::get($this->elements, $group, []);
  }

  public function setElement($group, Banner $element)
  {
    $this->elements[$group][] = $element;
  }

  public function isNotEmpty()
  {
    return !empty($this->elements);
  }

  public function render($template = '')
  {
    preg_match_all('/{([^{}\s]*)}/', $template, $matches);

    $replace = array();
    foreach($matches[1] as $group)
    {
      if( $banner = $this->getElement($group) )
      {
        $replace[$group] = $banner->render(['alt' => CHtml::encode($banner->title)], [], true);
      }
    }

    echo ViewHelper::replace($template, $replace, true);
  }
}