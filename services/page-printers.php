<?php get_header(); ?>

<div class="subheader locations-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 65
        )); 
    ?>
    <p>Printer Installation & Repair</p>
</div>

<div class="image-container">
    <div class="line1">
        <div><?php echo wp_get_attachment_image(66, 'full' ); ?></div>
        <div><?php echo wp_get_attachment_image(67, 'full' ); ?></div>
    </div>
    <div class="line2">
        <?php echo wp_get_attachment_image(68, 'full' ); ?>
    </div>
</div>

<div class="services-centered">
    <span>Home, Office, and Commercial Printers</span>
    <p>We service them all!</p>
    <p>A printer can be one of the most frustrating pieces of computer equipment on the market.</p>
    <p>The reason they’re so hard to get working has to do with the printer’s drivers and server configuration.</p>
    <p>We have the time and patience
to get the job done</p>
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