<?php get_header(); ?>

<div class="subheader computer-repair-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 59
        )); 
    ?>
    <p>Computer Repair</p>
</div>

<div class="image-container">
    <div class="line1">
        <div><?php echo wp_get_attachment_image(60, 'full' ); ?></div>
        <div><?php echo wp_get_attachment_image(62, 'full' ); ?></div>
    </div>
    <div class="line2">
        <?php echo wp_get_attachment_image(63, 'full' ); ?>
    </div>
</div>

<div class="services-centered">
    <span>Macs, Laptops, Window Machines</span>
    <p>We repair them all!</p>
    <p>We can fix anything from broken power supplies, to motherboards, disk drives, CPU’s, power adapters, keyboards, touchpads, screens.</p>
    <p>You name it. We can fix it!</p>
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