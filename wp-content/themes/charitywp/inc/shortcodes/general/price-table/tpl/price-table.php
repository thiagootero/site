<?php
$bg_level = $params['bg_level'] ? $params['bg_level'] : '';
$level = $params['level'] ? $params['level'] : '';
$price = $params['price'] ? $params['price'] : '';
$period = $params['period'] ? $params['period'] : '';
$panel_list   = $params['panel'] ? $params['panel'] : '';

$bg_level_css = 'style=" background: ' . $bg_level . ';"';

?>
<div class="thim-price-table">
    <?php if(!empty($level)){ ?>
        <div class="level" <?php echo ent2ncr($bg_level_css) ?>>
            <?php echo esc_html($level) ?>
        </div>
    <?php } ?>
    <?php if(!empty($price)){ ?>
        <div class="price">
            <?php echo esc_html($price) ?>
        </div>
    <?php } ?>
    <?php if(!empty($period)){ ?>
        <div class="period">
            <?php echo esc_html($period) ?>
        </div>
    <?php } ?>
    <?php if(!empty($panel_list)){
        echo '<div class="list-panel">'; 
        foreach($panel_list as $panel){
           
    ?>
        <div class="panel">
           <?php
                 if($panel['panel_include'] == true || $panel['panel_include'] =='yes'){
                     echo '<i class="las include la-check"></i>';
                 }else{
                     echo '<i class="las la-times"></i>';
                 }

                 echo esc_html($panel['panel_title']);
           ?>
        </div>
    <?php 
        }
        echo '</div>'; 
    }
    ?>
    <?php if(!empty($params['link_text']) && $params['link']){ ?>
        <a class="link" href="<?php echo esc_url($params['link']) ?>"><?php echo esc_html($params['link_text']) ?></a>
    <?php } ?>        
</div>