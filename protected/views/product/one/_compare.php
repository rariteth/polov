<?php if( $similarDataProvider->totalItemCount > 0 ) { ?>
  <section id="similar">
    <div class="tabs vitrine-tabs js-tabs">
      <ul class="wrapper level-1-paddings tabs-nav" style="margin-bottom: 1rem">
        <li><a href="#card-other-tab-1"><span>Похожие модели</span></a></li>
        <li class="not-mobile"><a href="#card-other-tab-2"><span>Сравнить модели (150)</span></a></li>
      </ul>

      <div class="vitrine-tabs-content white-body">
        <div id="card-other-tab-1" class="tabs-panel gray-card-section">
          <div class="wrapper level-1-paddings">
            <?php $this->widget('FListView', array(
              'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
              'dataProvider' => $similarDataProvider,
              'itemView' => '/product/_product_block',
              'columnsCount' => 5,
              'productDummy' => '<div class="product product-dummy"></div>'
            ));?>
          </div>
        </div>

        <div id="card-other-tab-2" class="tabs-panel">
          <div class="wrapper">
            <div class="compare collapsed extended-m js-compare">
              <div class="group normal-m">
                <div class="compare-table params-half">
                  <table>
                    <tr>
                      <th colspan="2">
                        <div class="uppercase bb normal-m">Характеристики сравнения</div>
                        <div class="compare-params-toggler radio-field double-m">
                          <span class="compare-params-toggler-label">Все</span>
                          <label class="radio">
                            <input type="radio" name="compare-params-toggler" value="all" checked />
                          </label>
                        </div>
                        <div class="compare-params-toggler radio-field">
                          <span class="compare-params-toggler-label">Различающиеся</span>
                          <label class="radio">
                            <input type="radio" name="compare-params-toggler" value="different" />
                          </label>
                        </div>
                      </th>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-1.png" alt="" /></td>
                      <td>Материал рамы:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-2.png" alt="" /></td>
                      <td>Тип тормозов:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-3.png" alt="" /></td>
                      <td>Тормоза:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-4.png" alt="" /></td>
                      <td>Вилка:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-5.png" alt="" /></td>
                      <td>Задний амортизатор:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-1.png" alt="" /></td>
                      <td>Материал рамы:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-2.png" alt="" /></td>
                      <td>Тип тормозов:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-3.png" alt="" /></td>
                      <td>Тормоза:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-4.png" alt="" /></td>
                      <td>Вилка:</td>
                    </tr>
                    <tr>
                      <td><img src="/f/images/param-icon-5.png" alt="" /></td>
                      <td>Задний амортизатор:</td>
                    </tr>
                  </table>
                </div>

                <div class="compare-table values-half">
                  <table>
                    <tr class="vitrine">
                      <th class="product">
                        <div class="product--icons"></div>
                        <a href="/velosiped_schwinn_heavy_duty_2014/" class="product--image">
                          <img src="/f/product/pre_product_1.jpg" alt="Велосипед Schwinn Heavy Duty (2014)">
                        </a>
                        <div class="product--name">
                          <a href="/velosiped_schwinn_heavy_duty_2014/">Велосипед Schwinn Heavy Duty (2014)</a>
                        </div>
                        <div class="product--article">арт. 12345</div>
                        <div class="product--price-block">
                          <div class="price">15 500 <span class="currency">руб.</span></div>
                        </div>
                        <div class="product--gift-link"><a href="">+ подарок на 2 000 руб.</a></div>
                        <div class="text-center">
                          <a data-id="6" data-type="product" class="btn green-btn h33btn w142btn s19 uppercase buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                        </div>
                        <div class="product--credit-link"><a href="">Кредит от 100 000 руб.</a></div>
                      </th>
                      <th class="product">
                        <div class="product--icons"></div>
                        <a href="/velosiped_schwinn_heavy_duty_2014/" class="product--image">
                          <img src="/f/product/pre_product_1.jpg" alt="Велосипед Schwinn Heavy Duty (2014)">
                        </a>
                        <div class="product--name">
                          <a href="/velosiped_schwinn_heavy_duty_2014/">Велосипед Schwinn Heavy Duty (2014)</a>
                        </div>
                        <div class="product--article">арт. 12345</div>
                        <div class="product--price-block">
                          <div class="price">15 500 <span class="currency">руб.</span></div>
                        </div>
                        <div class="product--gift-link"><a href="">+ подарок на 2 000 руб.</a></div>
                        <div class="text-center">
                          <a data-id="6" data-type="product" class="btn green-btn h33btn w142btn s19 uppercase buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                        </div>
                        <div class="product--credit-link"><a href="">Кредит от 100 000 руб.</a></div>
                      </th>
                      <th class="product">
                        <div class="product--icons"></div>
                        <a href="/velosiped_schwinn_heavy_duty_2014/" class="product--image">
                          <img src="/f/product/pre_product_1.jpg" alt="Велосипед Schwinn Heavy Duty (2014)">
                        </a>
                        <div class="product--name">
                          <a href="/velosiped_schwinn_heavy_duty_2014/">Велосипед Schwinn Heavy Duty (2014)</a>
                        </div>
                        <div class="product--article">арт. 12345</div>
                        <div class="product--price-block">
                          <div class="price">15 500 <span class="currency">руб.</span></div>
                        </div>
                        <div class="product--gift-link"><a href="">+ подарок на 2 000 руб.</a></div>
                        <div class="text-center">
                          <a data-id="6" data-type="product" class="btn green-btn h33btn w142btn s19 uppercase buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                        </div>
                        <div class="product--credit-link"><a href="">Кредит от 100 000 руб.</a></div>
                      </th>
                      <th class="product">
                        <div class="product--icons"></div>
                        <a href="/velosiped_schwinn_heavy_duty_2014/" class="product--image">
                          <img src="/f/product/pre_product_1.jpg" alt="Велосипед Schwinn Heavy Duty (2014)">
                        </a>
                        <div class="product--name">
                          <a href="/velosiped_schwinn_heavy_duty_2014/">Велосипед Schwinn Heavy Duty (2014)</a>
                        </div>
                        <div class="product--article">арт. 12345</div>
                        <div class="product--price-block">
                          <div class="price">15 500 <span class="currency">руб.</span></div>
                        </div>
                        <div class="product--gift-link"><a href="">+ подарок на 2 000 руб.</a></div>
                        <div class="text-center">
                          <a data-id="6" data-type="product" class="btn green-btn h33btn w142btn s19 uppercase buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                        </div>
                        <div class="product--credit-link"><a href="">Кредит от 100 000 руб.</a></div>
                      </th>
                      <th class="product">
                        <div class="product--icons"></div>
                        <a href="/velosiped_schwinn_heavy_duty_2014/" class="product--image">
                          <img src="/f/product/pre_product_1.jpg" alt="Велосипед Schwinn Heavy Duty (2014)">
                        </a>
                        <div class="product--name">
                          <a href="/velosiped_schwinn_heavy_duty_2014/">Велосипед Schwinn Heavy Duty (2014)</a>
                        </div>
                        <div class="product--article">арт. 12345</div>
                        <div class="product--price-block">
                          <div class="price">15 500 <span class="currency">руб.</span></div>
                        </div>
                        <div class="product--gift-link"><a href="">+ подарок на 2 000 руб.</a></div>
                        <div class="text-center">
                          <a data-id="6" data-type="product" class="btn green-btn h33btn w142btn s19 uppercase buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                        </div>
                        <div class="product--credit-link"><a href="">Кредит от 100 000 руб.</a></div>
                      </th>
                      <th class="product">
                        <div class="s18 uppercase light dark-gray half-m">Подобрать модель<br />для сравнения</div>
                        <div class="half-m"><img src="/i/bike-plug.png" alt="" /></div>
                        <div class="selection-block half-m">
                          <div class="half-m gray-select">
                            <select>
                              <option selected disabled>По цене</option>
                              <option>до 5 000</option>
                              <option>до 10 000</option>
                            </select>
                          </div>
                          <div class="half-m gray-select">
                            <select>
                              <option selected disabled>По типу</option>
                              <option>до 5 000</option>
                              <option>до 10 000</option>
                            </select>
                          </div>
                          <div class="half-m gray-select">
                            <select>
                              <option selected disabled>По бренду</option>
                              <option>до 5 000</option>
                              <option>до 10 000</option>
                            </select>
                          </div>
                          <div class="half-m gray-select">
                            <select>
                              <option selected disabled>По росту</option>
                              <option>до 5 000</option>
                              <option>до 10 000</option>
                            </select>
                          </div>
                        </div>
                        <a href="" class="btn dark-gray-btn h33btn p12btn s18 uppercase medium">Подобрать</a>
                      </th>
                    </tr>
                    <tr>
                      <td>Карбон</td>
                      <td>Алюминий 6069</td>
                      <td>Карбон</td>
                      <td>Карбон</td>
                      <td>Карбон</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Formula RC Tune hydr. descbrake</td>
                      <td>Avid Elixir 5</td>
                      <td>Tektro Gemini hydraulic disc, 180/180 mm</td>
                      <td>Avid Elixir 5</td>
                      <td>Avid Elixir 5</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Suntour XCR-RL, 120 mm, remote lockout</td>
                      <td>RockShox Lyric R Coil 160mm</td>
                      <td>Fox 32 Float CTD Remote O/C, 100mm</td>
                      <td>RockShox Lyric R</td>
                      <td>RockShox Lyric R</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Fox Float CTD Remote</td>
                      <td>165x38mm RockShox Monarch R HV</td>
                      <td>Suntour Epicon-LO D, Air Shock 130mm</td>
                      <td>165x38mm RockShox Monarch R HV 165x38mm RockShox Monarch R HV</td>
                      <td>165x38mm RockShox Monarch R HV 165x38mm RockShox Monarch R HV</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Карбон</td>
                      <td>Алюминий 6069</td>
                      <td>Карбон</td>
                      <td>Карбон</td>
                      <td>Карбон</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td>Гидравлика</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Formula RC Tune hydr. descbrake</td>
                      <td>Avid Elixir 5</td>
                      <td>Tektro Gemini hydraulic disc, 180/180 mm</td>
                      <td>Avid Elixir 5</td>
                      <td>Avid Elixir 5</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Suntour XCR-RL, 120 mm, remote lockout</td>
                      <td>RockShox Lyric R Coil 160mm</td>
                      <td>Fox 32 Float CTD Remote O/C, 100mm</td>
                      <td>RockShox Lyric R</td>
                      <td>RockShox Lyric R</td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>Fox Float CTD Remote</td>
                      <td>165x38mm RockShox Monarch R HV</td>
                      <td>Suntour Epicon-LO D, Air Shock 130mm</td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
                  </table>
                </div>
              </div>

              <div class="text-right">
                <a href="#" class="btn green-btn h52btn p12btn s22 uppercase light js-toggle-compare-params">Все параметры для сравнения</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
<?php } ?>

