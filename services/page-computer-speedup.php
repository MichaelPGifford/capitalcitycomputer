<?php get_header(); ?>

<div class="subheader locations-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 64
        )); 
    ?>
    <p>Computer Speed & Cleanup</p>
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
    <p>Most people think Macbooks and Apple computers are immune to viruses. They’re wrong. </p>
    <p>Actually, malware creators have been targeting apple computers for years just because of this one common misconception.</p>
    <p>Most of the time a slow computer is caused by some type of malware. It can disguise itself in many forms. It can live in any file anywhere on your computer. From windows .exe files, Google Chrome Browser Extensions, .dll files, and more.</p>
    <p>Sometimes a computer is slow just because it doesn’t have enough memory, disk speed, or processing power.</p>
    <p>Call us and we’ll speed up your computer.</p>
    <p>We have a fix for it all!</p>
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