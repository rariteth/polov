<?php

/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components
 *
 * @property FController $controller
 * @property SClientScript $clientScript
 * @property SAssetManager $assetManager
 * @property ScriptsFactory $mainscript
 * @property FWebUser $user
 * @property FUrlManager $urlManager
 * @property SFormatter $format
 * @property Email $email
 * @property SNotification $notification
 * @property RequestRedirectComponent $requestRedirect
 * @property EPhpThumb $phpThumb
 * @property Meta $meta
 * @property CAttributeCollection $params
 * @property argilla\ext\location\Location $location
 * @property argilla\modules\promoCode\components\PromoManager $promo
 * @property CreditSystem $credit
 * @property Cackle $cackle
 * @property argilla\ext\tagmanager\GoogleTagManager $tagmanager
 * @property EventManager $eventManager
 * @property Response $response
 * @property CDbConnection $dbMssql The database eurowine connection.
 * @property argilla\filter\FilterComponent $filter
 * @property FilterHttpRequest $request The request component.
 * @method \argilla\core\module\Module getModule()
 */
class FApplication extends CWebApplication
{
  /**
   * @param CController $controller
   * @param CAction $action
   *
   * @return bool
   */
  public function beforeControllerAction($controller, $action)
  {
    if($controller instanceof FController) {
      $this->getComponent('meta');
      $this->onBeforeControllerAction(new CEvent($this));
    }

    return parent::beforeControllerAction($controller, $action);
  }

  public function onBeforeControllerAction(CEvent $event)
  {
    $this->raiseEvent('onBeforeControllerAction', $event);
  }

  protected function init()
  {
    parent::init();

    $this->setProjectName();

    $moduleManager = new argilla\core\module\ModuleManager();
    $this->setModules($moduleManager->getFrontendModules());
    $moduleManager->initializeModules();
  }

  protected function setProjectName()
  {
    if( empty($this->params->project) && isset($_SERVER['SERVER_NAME']) )
    {
      $this->params->project = preg_replace("/^www./", '', Utils::getServerName());
    }
  }
}