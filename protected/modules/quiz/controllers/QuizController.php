<?php
namespace argilla\modules\quiz\controllers;

use argilla\modules\quiz\components\QuizFormBehavior;
use argilla\modules\quiz\models\Quiz;
use CMap;
use FController;
use ResponseData;
use Yii;

/**
 * Class QuizController
 * @mixin QuizFormBehavior
 */
class QuizController extends FController
{
  public $layout = 'lite';

 public function behaviors()
 {
   return CMap::mergeArray(parent::behaviors(), [
     'quizFormBehavior' => ['class' => QuizFormBehavior::class]
   ]);
 }

  public function actionIndex()
  {
    $this->render('index');
  }

  public function actionFindProducts()
  {
    $responseData = new ResponseData();
    $responseData->setCustomData([
      'products' => $this->getProductsData()
    ]);

    Yii::app()->response->json($responseData);
  }

  protected function getProductDataProvider(): \CDataProvider
  {
    $condition = Yii::app()->request->getPost(\CHtml::modelName(Quiz::class))['condition'];
    $condition = !empty($condition) ? json_decode($condition) : [];

    $quizService = new \argilla\modules\quiz\QuizService();
    $dataProvider = $quizService->getProductDataProvider($condition, 8);

    return $dataProvider;
  }

  protected function getProductsData(): array
  {
    $dataProvider = $this->getProductDataProvider();

    return array_map(function(\Product $product) {
      return [
        'id' => $product->id,
        'offerId' => $product->getSomeOffer() ? $product->getSomeOffer()->id : '',
        'name' => $product->getHeader(),
        'image' => $product->image->pre,
        'price' => \PriceHelper::price($product->getPrice(), ' руб.', 0),
        'priceOld' => \PriceHelper::price($product->getPriceOld(), ' руб.', 0),
        'unit' => !empty($product->unit_in_pack) ? \ViewHelper::unit($product->unit_in_pack) : \ViewHelper::unit($product->unit)
      ];
    }, $dataProvider->getData());
  }
}
