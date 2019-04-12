<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BackendMenuComponent extends CApplicationComponent
{
  /**
   * @var BackendMenuBuilder
   */
  protected $menuBuilder;

  public function init()
  {
    $this->menuBuilder = new BackendMenuBuilder();
  }

  /**
   * @return array
   * @throws CException
   */
  public function getFirstLevel()
  {
    $menu = $this->menuBuilder->getFirstLevel();
    $menu[] = [
      'label' => '<i class="fa fa-user"></i> Выход ('.Yii::app()->user->name.')',
      'url' => array('/base/logout'),
      'itemOptions' => array('class' => 'logout'),
    ];

    $countElement = Yii::app()->alert->getCounter()->html();
    //$countElement = $alertCounter->count ? '<span class="label '.$alertCounter->class.'">'.$alertCounter->count.'</span>' : '';

    array_unshift($menu,  [
      'label' => '<i class="fa fa-dashboard"></i>'.$countElement.' Панель',
      'url' => array('/base/index'),
      'itemOptions' => array('class' => 'logout'),
    ]);

    return $menu;
  }

  /**
   * @return array|mixed
   * @throws CException
   */
  public function getSecondLevel()
  {
    return $this->menuBuilder->getSecondLevel();
  }

  /**
   * @param $moduleKey
   *
   * @return null
   * @throws CException
   */
  public function getThirdLevel($moduleKey)
  {
    return $this->menuBuilder->getThirdLevel($moduleKey);
  }

  public function menuIsCollapsed()
  {
    $cookies = Yii::app()->request->getCookies();
    $value = $cookies->contains('BACKEND_MENU_IS_COLLAPSED') ? $cookies['BACKEND_MENU_IS_COLLAPSED']->value : false;

    return $value === 'true' ? true : false;
  }

  /**
   * @param string $default
   *
   * @return string
   * @throws CException
   */
  public function getDefaultRout($default = '')
  {
    if( $groups = $this->getFirstLevel() )
    {
      return Arr::reset($groups)['route'];
    }

    return $default;
  }

  /**
   * @return BackendMenuBuilder
   */
  public function getMenuBuilder()
  {
    return $this->menuBuilder;
  }
}