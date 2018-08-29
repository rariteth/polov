<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 28.08.2018 14:50
 * @project oboima-gm
 */

/**
 * Class FacetAliasBehavior
 *
 * @property string $parameter
 * @property string $facetAlias
 */
class FacetAliasBehavior extends SActiveRecordBehavior
{
    /**
     * @var DaoFacet
     */
    protected $daoFacet;

    protected static $classPrefix = 'Product';

    protected $parameter;

    public $variantAttribute = 'id';

    protected $facetAlias;

    public function getFacetAlias()
    {
        if (is_null($this->facetAlias))
        {
            if ($this->owner->isNewRecord)
                return '';

            $variantData = $this->getDaoFacet()->getVariantByAttributes(['parameter' => $this->getParameter(), 'variant' => $this->owner->{$this->variantAttribute}], true);

            $this->facetAlias = Arr::get($variantData, 'alias', $this->owner->id, true);
        }

        return $this->facetAlias;
    }


    public function getParameter()
    {
        if (is_null($this->parameter))
        {
            $this->parameter = lcfirst(str_replace(static::$classPrefix, '', get_class($this->owner))).'_id';
        }

        return $this->parameter;
    }

    public function setParameter($parameter)
    {
        $this->parameter = $parameter;
    }

    /**
     * @return DaoFacet
     */
    public function getDaoFacet()
    {
        if( is_null($this->daoFacet) )
        {
            $this->daoFacet = new DaoFacet();
        }

        return $this->daoFacet;
    }
}