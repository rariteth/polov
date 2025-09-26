$(function() {

  jQuery('body').on('click','#city-popup ul li',function(){
      var ar = jQuery(this);
      var items = Array('partitionregions', 'sectionregions', 'tagregions', 'section', 'one', 'oneregions');
      jQuery.ajax({
        url: '/choice/',
        method: 'post',
        dataType: 'html',
        data: {city: jQuery(this).text(), cityid: jQuery(this).attr('data-id')},
        success: function(data){
         
            cities = ['spb', 'mytithi', 'korolev', 'ljubercy'];

            str = location.pathname;
            curent = jQuery(ar).attr('data-url');
            console.log('curent', curent);
            find = false;
            for (let city of cities) {
              if (str.includes(city)) {
                console.log('find city', city);
                str = str.replace(city, curent );
                console.log('second str',str);    
                find = true;                
              }
            }
            str = str.replace(/\/\//g, '/');

             if (!find){         
               str = '/'+curent+str;               
             }
             
             if(items.indexOf(jQuery('.site-content').data('action')) > -1) window.location.href = str;
             else location.reload();
          
          
          
        }
      });
      return false;

  });

  jQuery('body').on('click','.mobile-menu__address',function(e){
    jQuery('.mobile-menu__close').click();
    jQuery('.header__address').trigger('click');
  });

  jQuery('.footer_panel_widget_wrap').on('click','div',function(){
    if(jQuery(this).hasClass('link_wa')) window.open(jQuery(this).attr('data-url'), '_blank');
    if(jQuery(this).hasClass('phone_call')) location.href = jQuery(this).attr('data-url');
    if(jQuery(this).hasClass('link_callback')) jQuery('.header__callback').click();
    if(jQuery(this).hasClass('link_search')) jQuery('.header__icon--search').click();
    if(jQuery(this).hasClass('link-mobile-menu')) jQuery('body').toggleClass('menu-is-opened');
    if(jQuery(this).hasClass('link_contacts')) location.href = jQuery(this).attr('data-url');
  });

  jQuery('body').on('click','.product_fixed_btn',function(){
    jQuery('.product-card .product-card__controls .product-card__fast-order-link').click();
  });

  jQuery('.product_fixed_panel .product-card__actions').html(jQuery('.product-card__main-header .product-card__actions').html());
  jQuery('.prod_panel_btns').html(jQuery('.product-card__controls').html());

  if(jQuery(window).width() > 1150){
    var lastScrollTop = 0;
    jQuery(window).scroll(function(e) {
      var st = jQuery(this).scrollTop();
      if (st > lastScrollTop){
        console.log(e.originalEvent.wheelDelta);
        var offset = jQuery('.product-card .product-card__controls').offset();
        if(st > (offset.top + jQuery('.product-card .product-card__controls').height())) jQuery('.product_fixed_panel').show();
        else jQuery('.product_fixed_panel').hide();
      } else jQuery('.product_fixed_panel').hide();
      lastScrollTop = st;
    });
  }

});
