<?php
    $title_style = $description_style = $bg_color_css = '';
    $img_id = $params['simple_background_image'];
    $title = $params['title'] ? $params['title'] : '';
    $description_content = $params['description_content'] ? $params['description_content'] : '';
    $link = $params['link'] ? $params['link'] : '#';
    $read_text = $params['read_text'] ? $params['read_text'] : '';
    $title_font_weight = $params['font_weight'];
    $title_font_size = $params['font_size'] ? $params['font_size'] : '';
    $title_color = $params['text_color'] ? $params['text_color'] : '';
    $description_text_color = $params['description_text_color'] ? $params['description_text_color'] :'';
    $bg_color = $params['bg_color'] ? $params['bg_color'] : '';
    $title_style = 'font-weight:' . $title_font_weight . ';';
    if(!empty($title_font_size)){
        $title_style .= 'font-size:' . $title_font_size . 'px;';
    }
    if(!empty($title_color)){
        $title_style .= 'color:' . $title_color . ';';
    }
    if(!empty($description_text_color)){
        $description_style .= 'color:' . $description_text_color . ';';
    }
    if(!empty($bg_color)){
        $bg_color_css .= 'background:' . $bg_color . ';';
    }
?>

<div class="thim-box <?php echo esc_attr($params['box_style']) ?>">
        <div class="thumb">
            <?php
                $img_url = wp_get_attachment_image_url($img_id,array(800,540));
                if(!empty($img_url)){
            ?>
                <img src="<?php echo esc_url($img_url) ?>" alt="<?php echo esc_attr__('IMG','charity-wp') ?>">
            <?php } ?>
        </div>
        <div class="inner" style="<?php echo ent2ncr($bg_color_css) ?>">
            <h4 class="title" >
                <a href="<?php echo esc_url($link) ?>" style="<?php echo ent2ncr($title_style) ?>">
                    <?php echo esc_html($title) ?>
                </a>
           </h4>
            <p class="content" style="<?php echo ent2ncr($description_style) ?>"><?php echo esc_html($description_content) ?></p>
            <a href="<?php echo esc_url($link) ?>" class="link"><?php echo esc_html($read_text) ?> <i class="las la-arrow-right"></i></a>
        </div>
</div>