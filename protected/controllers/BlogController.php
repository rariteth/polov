<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class BlogController extends FController
{
  public function actionIndex()
  {
    $this->breadcrumbs = array('Блог');

    $this->render('index');
  }

  public function actionPost_1()
  {
    $this->breadcrumbs = array('Блог', 'Название поста');

    $this->render('post_1');
  }

  public function actionPost_2()
  {
    $this->breadcrumbs = array('Блог', 'Название поста');

    $this->render('post_2');
  }
}