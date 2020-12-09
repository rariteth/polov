<?php echo "<?php\r\n";?>
/**
* @author <?php echo isset(Yii::app()->params['author']) ? Yii::app()->params['author']."\r\n" : "... <...@...>\r\n"?>
* @link https://github.com/shogodev/argilla/
* @copyright Copyright &copy; 2003-<?php echo date('Y')?> Shogo
* @license http://argilla.ru/LICENSE
*
* Пример подключения:
* public function behaviors()
* {
*   return CMap::mergeArray(parent::behaviors(), [
*     '<?php echo strtolower(substr($class, 0, 1)).substr($class, 1)?>' => array('class' => '<?php echo $class?>')
*   ]);
* }
*/
class <?php echo $class?> extends <?php echo $baseClass."\r\n"; ?>
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->set<?php echo $form?>();
  }

  /**
  * @param string $template
  *
  * @return FForm
  */
  public function get<?php echo $form?>($template = '<?php echo $form?>')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new <?php echo $model?>(), $this->owner);
    }

    return $this->form;
  }

  public function set<?php echo $form?>()
  {
    if( Yii::app()->request->getPost('<?php echo $model?>') )
    {
      $form = $this->get<?php echo $form?>();
      $form->ajaxValidation();
      $form->model->attachEventHandler('onBeforeSave', function ($event) {
        /** @var CActiveRecord $model */
        $model = $event->sender;
        if( $model->getTableSchema()->getColumn('url') )
          $model->url = Yii::app()->request->getUrlReferrer();
      });

      if( $form->save() )
      {
        $form->sendNotificationBackend();
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы <?php echo mb_strtolower($name)?>', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}