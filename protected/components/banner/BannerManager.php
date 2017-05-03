<?php
class BannerManager
{
  /**
   * @var BannerGroup[]
   */
  protected $bannerGroups = array();

  /**
   * @param Banner[] $banners
   */
  public function fill($banners)
  {
    $this->bannerGroups[] = new BannerGroup();
    $this->bannerGroups[] = new BannerGroup();

    $groupList = array('1/3', '2/3', 'line', 'big');

    foreach($groupList as $group)
    {
      foreach($this->getBannerByGroup($banners, $group) as $key => $banner)
      {
        if( $key == 2 )
          break;

        $this->bannerGroups[$key]->setElement($group, $banner);
      }
    }
  }

  /**
   * @return BannerGroup[]
   */
  public function getBannerGroups()
  {
    return $this->bannerGroups;
  }

  public function getBannerGroupsByIndex($index)
  {
    return $this->bannerGroups[$index];
  }

  public function isNotEmpty()
  {
    $result = false;
    foreach($this->bannerGroups as $bannerGroup)
    {
      $result = max($result, $bannerGroup->isNotEmpty());
    }
    return $result;
  }

  /**
   * @param Banner[] $banners
   * @param string $group
   *
   * @return array
   */
  protected function getBannerByGroup($banners, $group)
  {
    $result = array();
    foreach($banners as $banner)
    {
      if( $banner->group == $group )
        $result[] = $banner;
    }

    return $result;
  }
}