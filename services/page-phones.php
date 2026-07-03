<?php get_header(); ?>

<div class="subheader locations-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 65
        )); 
    ?>
    <p>Phone Help & Services</p>
</div>

<div class="image-container">
    <div class="line1">
        <div><?php echo wp_get_attachment_image(71, 'full' ); ?></div>
        <div><?php echo wp_get_attachment_image(69, 'full' ); ?></div>
    </div>
    <div class="line2">
        <?php echo wp_get_attachment_image(70, 'full' ); ?>
    </div>
</div>

<div class="services-centered">
    <span>Samsung, Apple, and Old Mobile Phones</span>
    <p>We provide help to all!</p>
    <p>If your phone just updated and you can't figure out how to use it.</p>
    <p>If your phone broke and you lost all your contacts.</p>
    <p>If the service is bad in your area.</p>
    <p>Or even if you're just frustrated.</p>
    <p>We got you covered!</p>
    <p>Guaranteed</p>
</div>

<div class="services-btns-container">
<div class="services-btn-flex">
    <a href="/capitalcitycomputer/quotes/" class="btn">Schedule Your Appointment Today!</a>
</div>

<p class="or">Or</p>

<div class="services-btn-flex">
    <a href="/capitalcitycomputer/testimonials/" class="btn-white"><p>Read Our Reviews</p></a>
</div>
</div>
<?php get_footer(); ?>