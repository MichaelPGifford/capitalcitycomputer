<?php get_header(); ?>

<div class="subheader reviews-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 42
        )); 
    ?>
    <p>Check Out Our Customer Reviews</p>
</div>

<div class="testimonials">
    <?php
        get_template_part('template-parts/testimonials'); 
    ?>
</div>

<div class="write-review">
    <?php
        get_template_part('template-parts/reviewus'); 
    ?>
</div>

<?php get_footer(); ?>