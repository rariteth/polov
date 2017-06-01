<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.menu.controllers
 */
class BMenuCustomItemController extends BController
{
  public $showInMenu = false;

  /**
   * @var string
   */
  public $name = 'Попап пользовательского меню';

  /**
   * @var string
   */
  public $modelClass = 'BFrontendCustomMenuItem';

  public function actionCreate()
  {
    $model = new BFrontendCustomMenuItem;
    $model->attributes = Yii::app()->request->getQuery(get_class($model));

    if( $parent = Yii::app()->request->getQuery('parent') )
    {
      $model->attachEventHandler('onAfterSave', function (CEvent $event) use ($parent)
      {
        /**
         * @var BFrontendCustomMenuItem $customMenuItem
         */
        $customMenuItem = $event->sender;

        $parentModel = BFrontendMenu::model()->findByPk($parent);
        $parentModel->addEntry($customMenuItem);
      });
    }

    $this->actionSave($model);
  }

  protected function getModelsAllowedForSave()
  {
    return array('data' => 'BFrontendCustomMenuItemData');
  }
}