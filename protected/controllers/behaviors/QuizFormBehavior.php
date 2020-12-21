<?php

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\terms\TermBuilder;
use argilla\elasticSearch\common\ElasticFactory;

/**
* @author Alexey Tatarinov <tatarinov@shogo.ru>
* @link https://github.com/shogodev/argilla/
* @copyright Copyright &copy; 2003-2020 Shogo
* @license http://argilla.ru/LICENSE
*
* Пример подключения:
* public function behaviors()
* {
*   return CMap::mergeArray(parent::behaviors(), [
*     'quizFormBehavior' => array('class' => 'QuizFormBehavior')
*   ]);
* }
*/
class QuizFormBehavior extends SBehavior
{
  /** @var FForm|null */
  private $form;

  public function init()
  {
    $this->setQuizForm();
  }

  /**
  * @param string $template
  *
  * @return FForm
  */
  public function getQuizForm($template = 'QuizForm')
  {
    if( is_null($this->form) )
    {
      $this->form = new FForm($template, new Quiz(), $this->owner);
    }

    return $this->form;
  }

  public function setQuizForm()
  {
    if( Yii::app()->request->getPost('Quiz') )
    {
      $form = $this->getQuizForm();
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

        $this->getProducts();


        $responseData = new ResponseData();
        $responseData->addEvent('quizFromSubmit', ['result' => 'quizSentSuccess']);


        Yii::app()->response->json($responseData);
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы опрос', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }

  protected function getProducts()
  {
    $condition = Yii::app()->request->getPost(Quiz::class)['condition'];
    $condition = !empty($condition) ? json_encode($condition) : [];

    //$elastic = new  argilla\elasticSearch\facet\FacetClient();
    //$elastic->search();
/*
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().ElasticFactory::FACET_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQueryFromDbCriteria($criteria);
    $searchBuilder->buildSortingFromDbCriteria($criteria);


    $searchBuilder->setTermBuilder(new TermBuilder($filterTypeList));
    $searchBuilder->buildPostFilter($stateArray);
    $searchBuilder->buildAggregations($stateArray, $facetList);

    $result = $this->getConnection()->search($searchBuilder->build());
    $amounts = $this->extractFacet($result, $filterTypeList);
    $productIdList = $this->extractIdList($result);*/
  }
}