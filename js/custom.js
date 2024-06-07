$(function() {

  jQuery('body').on('click','#city-popup ul li',function(){
      var ar = jQuery(this);
      var items = Array('partitionregions', 'sectionregions', 'tagregions', 'section');
      jQuery.ajax({
        url: '/choice/',
        method: 'post',
        dataType: 'html',
        data: {city: jQuery(this).text(), cityid: jQuery(this).attr('data-id')},
        success: function(data){
         
            cities = ['spb', 'mytithi', 'korolev'];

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

});
