<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 24.08.2018 13:41
 * @project oboima-gm
 */

class SpecialFilterBehavior extends SBehavior
{

    public $collectionsListPageSize = 1000;

    public $collectionsListPageVar = 'collection-page';

    public $collectionsFilterParam = 'collection_id';

    public $categoryFilterParam = 'category_id';

    /**
     * @param array $renderData
     * @param \argilla\filter\components\Filter $filter
     */
    public function buildRenderDataForFilterElements($renderData, $filter)
    {
        $ret = [
            'collectionsListData' => [],
        ];

        /*
         * Спец. блок Коллекций, работающий как фильтр, но выглядящий как ListView
         */
        $collectionsElement = $filter->elements()->get($this->collectionsFilterParam);

        if ($collectionsElement && count($collectionsElement->items) >= 2)
        {
            $ids = Arr::getColumn($collectionsElement->items, 'id', false);
            $criteria = (new CDbCriteria())
                ->compare('id', $ids);
            $list = ProductCollection::model()->findAll($criteria);

            if (!empty($list))
            {
                /** @var FilterHttpRequest $request */
                $request = Yii::app()->request;
                foreach ($list as $collection)
                {
                    /** @var ProductCollection $collection */
                    /** @var \argilla\filter\components\elements\items\url\FilterElementItemUrl $collection */
                    $item = Arr::getValue($collectionsElement->items, $collection->id, null);
                    $collection->url = $item;// Чтобы воспользоваться стандартным для фильтра алгоритмом генерации ссылок!
                }

                $dataProvider = new FArrayDataProvider($list);

                /** @var FPagination $pagination */
                $pagination = $dataProvider->pagination;
                $pagination->pageSize = ($this->collectionsListPageSize > 0 ? $this->collectionsListPageSize : 5);
                $pagination->pageVar = (!empty($this->collectionsListPageVar) ? $this->collectionsListPageVar : 'collection-page');
                //$pagination->excludeFilterParams[] = $this->collectionsFilterParam;// Чтобы можно было переключать страницы при выбранном фильтре по параметру...

                // Половина проверок при генерации URL'ов идёт через Yii::app()->urlManager...
                $manager = Yii::app()->urlManager;
                if ($manager instanceof FUrlManager)
                {
                    $addParams = [$pagination->pageVar => 1];
                    $defParams = array_merge(
                        $addParams,
                        $manager->getDefaultParams()
                    );
                    $manager->setDefaultParams($defParams);
                }

                // ..но вторая половина проверок напрямую обращается к $manager->rules
                // Особенно FController::getActionParams()
                // Решил конртоллер не трогать, т.к. трудно сказать, на что это повлияет, слишком много времени на тестирование
                $ruleIndex = $manager->ruleIndex;
                $defParams = Arr::getValue($manager->rules, [$ruleIndex, 'defaultParams']);
                $manager->rules[$ruleIndex]['defaultParams'] = array_merge(
                    $addParams,
                    is_array($defParams) ? $defParams : []
                );

                // Если это AJAX-запрос для подгрузки новой страницы в список коллекций, не надо рендерить тяжеленный список товаров!
                // Определить это мым можем до автоматической инициализации $pagination т.к. оно пишет в $_GET
                $selectedPage = (int) $request->getParam($pagination->pageVar, 0);
                if ($selectedPage > 0 && $request->isAjaxRequest)
                    $ret['noProductList'] = true;

                // Если выбрана какая-нибудь коллекция, покажем сразу ту страницу, на которой она находится
                $selected = $collectionsElement->getSelectedItems();
                if ($selectedPage <= 0 && !empty($selected))
                {
                    $arr = array_values($collectionsElement->items);
                    $key = array_search(reset($selected), $arr);
                    $pagination->currentPage = floor($key / $pagination->pageSize);
                }

                // getData() инициализирует $pagination, иначе $pagination->getCurrentPage() будет выдавать ошибку
                $dataProvider->getData(true);

                // Название выбранного бренда для вывода в шаблон
                $categoryElement = $filter->elements()
                    ->get($this->categoryFilterParam);
                $labels = ($categoryElement ? Arr::getColumn($categoryElement->getSelectedItems(), 'label', '') : []);

                // Показать список коллекций сразу в развёрнутом виде?
                $expanded = Yii::app()->request->isAjaxRequest
                    || count($collectionsElement->getSelectedItems()) > 0
                    || $pagination->getCurrentPage() > 1;

                // Наконец-то добрались до формирования данных для шаблона
                $ret['collectionsListData'] = [
                    'dataProvider' => $dataProvider,
                    'categoryName' => implode(', ', $labels),
                    'expanded' => $expanded,
                ];
            }
        }

        return array_merge($renderData, $ret);
    }
}
