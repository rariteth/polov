<?php
namespace argilla\modules\offerGenerator;

use CConsoleCommand;

class OfferGeneratorCommand extends CConsoleCommand
{
  /** @var OfferGenerator */
  private $generator;

  public function init()
  {
    parent::init();

    $this->generator = new OfferGenerator();
  }

  /**
   * @param $params
   * @param bool $skipExists Если продукт имеет ПТ, то для него не генеригуем, если флаг выключить то к нему добавятся новые значения
   */
  public function actionGenerateByParams($params, $skipExists = true)
  {
    $this->generateByParams($params, $skipExists);
  }

  public function actionRemoveAllOffers()
  {
    $daoOffer = new \DaoOffer();
    $daoOffer->deleteOffersByAttributes([]);
  }

  public function actionGenerateForAllProducts()
  {
    $this->generator->generateForAllProducts();
  }

  public function actionGenerateByRemainders()
  {
    $generator = new OfferGeneratorByRemainders(new OfferRepository());
    $generator->generate();
  }

  public function actionClearOffersWithoutRemainders()
  {
    $generator = new OfferGeneratorByRemainders(new OfferRepository());
    $generator->clearOffersWithoutRemainders();
  }

  /**
   * @param $parametersString
   */
  protected function generateByParams($parametersString, $skipExists)
  {
    $filteredParameters = $this->filterParameters($parametersString);

    if( !$filteredParameters )
    {
      echo 'Параменры не указаны.';
      return;
    }

    $this->generator->generateByParameters($filteredParameters, $skipExists);
  }

  /**
   * @param $parameterString
   *
   * @return array
   */
  private function filterParameters($parameterString)
  {
    $parameterString = preg_replace('/\s+/', '', $parameterString);

    return explode(',', $parameterString);
  }
}