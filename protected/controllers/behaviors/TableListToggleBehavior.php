<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Подключение:
 * public function behaviors()
 * {
 *   return CMap::mergeArray(parent::behaviors(), array(
 *     'tableListToggleBehavior' => array('class' => 'TableListToggleBehavior')
 *   ));
 * }
 *
 * Поведение имеет функционал "хранения в памяти" вида
 * отображения каталога, для конкретных разделов.
 */
class TableListToggleBehavior extends SBehavior
{
  /**
   * @var string Имя cookie где будет храниться информация о виде отображения каталога
   */
  public $cookieName = 'list_view_mode';

  /**
   * @var int Вид. (0 - список, 1 - таблица)
   */
  public $viewMode = 0;

  /**
   * @var array массив идентефикации маршрута (ключа) вида.
   * Вид на конкретной странице может зависеть от экшена контроллера
   * или категории товара.
   */
  protected $mapRoutes = [];

  /**
   * @param array $routes идентефикатор маршрута
   * @param bool|false $merge
   * @return $this
   */
  public function setRoute(array $routes, $merge = false)
  {
    if ($merge) {
      $this->mapRoutes = array_merge($this->mapRoutes, $routes);
    } else {
      $this->mapRoutes = $routes;
    }
    return $this;
  }

  /**
   * @param array $models
   * @param array $rules
   * @return $this
   */
  public function setRouteByModels(array $models, $rules = ['ProductSection' => ['value' => 'id', 'route' => 'section', 'viewAttribute' => 'view_mode']] )
  {
    foreach($models as $model)
    {
      $className = get_class($model);
      if (array_key_exists($className, $rules)) {
        $rule = $rules[$className];
        $this->mapRoutes[$rule['route']] = $model->{$rule['value']};
        //Если в модели установлено значение по умолчанию "отображения" запоминаем
        if (isset($model->{$rule['viewAttribute']})) {
          $this->viewMode = $model->{$rule['viewAttribute']};
        }
      }
    }
    return $this;
  }

  public function isTable()
  {
    $cookie = $this->getViewModeFromCookie();
    $isLine = $cookie === false ? $this->viewMode : $cookie;
    return !$isLine;
  }

  public function getViewTemplate()
  {
    return $this->isTable() ? '_product_block' : '_product_line';
  }

  public function getMapRouteJson()
  {
    return CJSON::encode($this->mapRoutes);
  }

  protected function getViewModeFromCookie()
  {
    if (!isset($_COOKIE[$this->cookieName])) {
      return false;
    }

    $cookies = $_COOKIE[$this->cookieName];
    $key = $this->getMapRouteJson();

    return isset($cookies[$key]) ? $cookies[$key] : false;
  }
}