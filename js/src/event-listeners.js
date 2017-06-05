/**
 * Created by dev on 05.06.17.
 */
if( argilla.event ) {

  argilla.event.attachEventHandler('load.page', function() {
    argilla.message('test !!!');
  });

}