<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductImportController $this
 * @var \argilla\modules\productExportImport\entity\BImport $model
 * @var BActiveForm $form
 */
?>
<?php //Yii::app()->breadcrumbs->show(); ?>


<?
$sid=$model->getId();
$listSheets=array_reverse($model->getSheets(),true);

if(!empty($_GET['errorMessage'])) {?>
<div id="flash-message" style="">
   <div id="yw-error"><div class="alert alert-error alert-floating col-xs-3 disabled alert in alert-block fade"><a class="close" data-dismiss="alert">×</a><?php echo $_GET['errorMessage']?></div></div>
</div>
<?php }
if(!empty($_GET['successMessage'])) {?>
<div id="flash-message" style="">
   <div id="yw-success"><div class="alert alert-success alert-floating col-xs-3 disabled alert in alert-block fade"><a class="close" data-dismiss="alert">×</a><?php echo $_GET['successMessage']?></div></div> 
</div>
<?php }?>


  <h3 class="box-title">Импорт</h3>

  <?php $this->renderPartial('common/_tabs', ['active' => 'importGSheets']);?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
        <tr><td colspan="2" style="padding: 0">
            <table class="table-bordered table-hover items table" style="margin-bottom: 0px;">
            <thead>
            <tr>
                <th>#</th>
                <th>Название выгрузки</th>
                <th>Тип</th>
                <th>Продуктов</th>
                <th>Предложений</th>
                <th>Всего строк</th>
                <th>Заголовки</th>
                <th>Дата и время (*серверное)</th>
                <th class="button-column">Действия</th></tr>
            </thead>
            <tbody>
            <?php 
            $i=0;
            foreach($listSheets as $title=>$gid) {
               
             $dateTimeArr=DateTimeImmutable::createFromFormat("Ymd_His", str_replace('export','',$title));
                ?>
                <tr id="<?php echo $gid?>">
                    <td class="center span1"><?php echo $gid?></td>
                    <td class=""><?php echo $title?></td>
                    <td class="type"><div class="loader"></div></td>
                    <td class="products"><div class="loader"></div></td>
                    <td class="offers"><div class="loader"></div></td>
                    <td class="countRow"><div class="loader"></div></td>
                    <td class="headers"><div class="loader"></div></td>
                    <td class="span3"><?php if($dateTimeArr) echo $dateTimeArr->format('d-m-Y H:i:s'); ?></td>
                    <td class="button-column">
                        <a id="import" class="btn btn-primary btn-flat btn-xs fa fa-download" title="Импортировать" rel="tooltip" href="<?php echo $this->createUrl('importRun')?>"><i class="icon-download"></i></a>
                        <?php
                            $this->widget('BAssignerButtonFullScreen', [
                              'label' => '<i class="icon-pencil"></i>',
                              'encodeLabel' => false, 
                              'htmlOptions' => array(
                                'class' => 'btn btn-primary btn-flat btn-xs fa fa-pencil',
                                'href' => '#',
                                'rel' => 'tooltip',
                                'title' => 'Редактировать'
                              ),
                              'assignerOptions' => [
                                'iframeUrl' => 'https://docs.google.com/spreadsheets/d/'.$sid.'/edit#gid='.$gid,
                                'addButton' => false,
                                'buttons' => []
                              ],
                              'type' => 'primary',
                              'popupDepended' => false,
                            ]);
                        ?>
                        <a id="delete" class="btn btn-primary btn-flat btn-xs fa fa-remove" title="Удалить" rel="tooltip" href="<?php echo $this->createUrl('importDelete')?>"><i class="icon-trash"></i></a>

                        <a id="external" target="_blank" class="btn btn-primary btn-flat btn-xs fa" title="Переход на сайт" href="https://docs.google.com/spreadsheets/d/<?php echo $sid?>/edit#gid=<?php echo $gid?>"><i class="fa fa-external-link" aria-hidden="true"></i></a>
                    </td>
                </tr>
            <?php }?>
            </tbody>
            </table>        
        </td></tr>
    </tbody>
  </table>
<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
      
        $('a.btn[id!=external]').on('click',function(e){
            
            e.preventDefault();
            
            const action=$(this).attr('id');
            
            const gid=$(this).closest('tr').attr('id');
            
            const href=$(this).attr('href');
            
            switch(action) {
                    
                case"import": 
                    document.location=href+"?gid="+gid;    
                break;    
                    
                case"delete": 
                    document.location=href+"?gid="+gid;    
                break;    
            }
            
        });
      
      
     //подгрузка данных
    $("tr[id]").each(function(){
        
       var gid=$(this).attr('id'), stor;
        
       //console.log(gid);
       //return;
       if((stor=sessionStorage.getItem('gid_'+gid))) {
           let result=JSON.parse(stor);
           //console.log(result);
           $("tr#"+gid+' td').each(function(){
               for (var key in result){
                   if(Array.isArray(result[key]) && key=='headers') result[key]='<textarea>'+result[key].join(';')+'</textarea>';
                   
                   if($(this).hasClass(key)) $(this).html(result[key]);
               }
           });
          return; 
       }
        
        fetch('<?php echo $this->createUrl('importAdditionalInfo')?>?gid='+gid)
          .then((response) => response.json())
          .then((result) => {
            //console.log(result);
            sessionStorage.setItem('gid_'+gid, JSON.stringify(result));
           
           $("tr#"+gid+' td').each(function(){
               for (var key in result){
                   if(Array.isArray(result[key]) && key=='headers') result[key]='<textarea>'+result[key].join(';')+'</textarea>';
                   
                   if($(this).hasClass(key)) $(this).html(result[key]);
               }
           });
           
          })     
          .catch((err) => {
            console.log(err)
          }) 
    });
      
      

    $('#yw-error .alert-error').alert().animate({opacity: 0.5}, 5000).fadeOut('fast')
    $('#yw-success .alert-success').alert().animate({opacity: 0.5}, 5000).fadeOut('fast')
  });

</script>

<style>
.loader {
  margin: auto;
  border: 2px solid #EAF0F6;
  border-radius: 50%;
  border-top: 2px solid #CCC;
  width: 20px;
  height: 20px;
  animation: spinner 4s linear infinite;
}

@keyframes spinner {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

</style>
