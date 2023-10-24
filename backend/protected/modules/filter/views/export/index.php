<div class="form-horizontal filters">
    <div class="checkbox-list filter-container">
    <?php

    $data=$model->getFullFilters();
    //var_dump($data);

    foreach($data as $key=>$label){

        echo '<div class="col-md-3 checkbox"><label><input id="'.$key.'" value="'.$key.'" type="checkbox" name="BProduct[]">'.$label.'</label></div>';
    }

    ?>
    </div>
</div>   
    