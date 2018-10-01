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

                $dataProvider = new FArrayDataProvider($list, ['pagination' => false]);

                // Название выбранного бренда для вывода в шаблон
                $categoryElement = $filter->elements()
                    ->get($this->categoryFilterParam);
                $labels = ($categoryElement ? Arr::getColumn($categoryElement->getSelectedItems(), 'label', '') : []);

                // Показать список коллекций сразу в развёрнутом виде?
                $expanded = Yii::app()->request->isAjaxRequest
                    || count($collectionsElement->getSelectedItems()) > 0
                 ;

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
