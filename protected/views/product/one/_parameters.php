<?php
/**
 * @var Product $model
 */
 ?>
    <div class="product-card--params">
    <?php if( $ratingCritics = WineHelper::getRatingCritics($model) ) {?>
      <dl class="param">
        <dt class="product--param-name">Рейтинги критиков</dt>
        <dd class="product--param-value">
          <div class="product--tags">
            <?php foreach($ratingCritics as $ratingCritic) {?>
              <?php WineHelper::renderRatingCritics($ratingCritic)?>
            <?php }?>
            <?php /*<a href="" class="tag js-ajax-overlay">Ещё</a> */?>
          </div>
        </dd>
      </dl>
    <?php }?>

    <?php /*if( PriceHelper::isNotEmpty($model->rating) ) {?>
      <dl class="param">
        <dt class="product--param-name">Рейтинги пользователей</dt>
        <dd class="product--param-value">
          <div class="product--rating"><?php echo $model->rating;?></div>
        </dd>
      </dl>
    <?php }*/?>

    <?php if( $regionUrl = WineHelper::getRegionUrl($model) ) {?>
      <dl class="param">
        <dt class="product--param-name">Регион:</dt>
        <dd class="product--param-value">
          <?php echo $regionUrl;?>
        </dd>
      </dl>
    <?php }?>

    <?php if( !WineHelper::hideCategory($model) ) {?>
      <dl class="param">
        <dt class="product--param-name">Производитель:</dt>
        <dd class="product--param-value">
          <a href="<?php echo WineHelper::createFilterUrl($model, $model->category);?>"><?php echo $model->category->name;?></a>
        </dd>
      </dl>
    <?php }?>

      <?php if( $model->type && in_array($model->section->id, [ProductSection::WINE_ID, ProductSection::CHAMPAGNE_ID]) ) {?>
        <dl class="param">
          <dt class="product--param-name">Цвет:</dt>
          <dd class="product--param-value">
            <a href="<?php echo $this->createUrl('product/type', ['type' => $model->type->url]);?>"><?php echo $model->type->name;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php if( $model->volume ) {?>
        <dl class="param">
          <dt class="product--param-name">Объем:</dt>
          <dd class="product--param-value">
            <a href="<?php echo WineHelper::createFilterUrl($model, $model->volume);?>"><?php echo $model->volume->name;?></a>
          </dd>
        </dl>
      <?php }?>

    <?php foreach($model->getParametersCard() as $parameter) {?>
      <?php if( $parameter->key == WineHelper::GRAPES_PARAMETER_KEY ) continue; ?>
      <dl class="param">
        <dt class="product--param-name"><?php echo $parameter->name;?>:</dt>
        <dd class="product--param-value">
          <?php echo WineHelper::createFilterParamUrl($model, $parameter);?>
        </dd>
      </dl>
    <?php }?>

    <?php /*
    <dl class="param">
      <dt class="product--param-name">Подходит к:</dt>
      <dd class="product--param-value">
        <a href="#">дичь</a>
        <a href="#">утка</a>
        <a href="#">грибы</a>
        <a href="#">крольчатина</a>
      </dd>
    </dl>*/?>

    <dl class="param socials-row not-mobile">
      <dt class="product--param-name">Поделиться:</dt>
      <dd class="product--param-value">
        <div class="share-block">
          <div class="ya-share2"
               data-bare="true"
               data-services="vkontakte,facebook,odnoklassniki,twitter,gplus,viber,whatsapp,telegram"
               data-title="<?php echo CHtml::encode(Utils::stripText($model->getHeader(), 50))?>"
               data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
               data-description="<?php echo CHtml::encode(Utils::stripText(strip_tags($model->notice), 120))?>"
               data-event="click"
               data-event-name="product.share">
          </div>
        </div>
      </dd>
    </dl>
  </div>
<?php /*
<?php if( $parameters ) { ?>
  <div id="params">
    <div class="h1 bb uppercase caption center m20">Характеристики</div>
    <div class="nofloat m30">
      <?php foreach(Arr::divide($parameters, 2) as $i => $part) { ?>
      <div class="<?php echo $i == 0 ? 'l' : 'r'?>-main">
        <table class="zero params-table">
          <?php foreach($part as $parameter) { ?>
          <tr>
            <th><?php echo $parameter->name?>:</th>
            <td><?php echo $parameter->value?></td>
          </tr>
          <?php } ?>
        </table>
      </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>
*/?>