<?php get_header(); ?>
<div class="subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 41
        )); 
    ?>
    <p>Services</p>
</div>

<div class="services-container">
<div class="services-heading">
    <p>At Capital City Computer, we perform a wide range of services targeted at people who don’t know much about computers or didn’t grow up with them.</p>
</div>

<div class="picture-box">
    <div class="printer"><?php echo wp_get_attachment_image(47, 'full' ); ?></div>
    <div class="pc"><?php echo wp_get_attachment_image(48, 'full' ); ?></div>
    <div class="phone"><?php echo wp_get_attachment_image(49, 'full' ); ?></div>
</div>
<div class="discover">
    <a href="">Discover</a>
    <a href="">Discover</a>
    <a href="">Discover</a>
</div>

<div class="click-call">
    <p>If you have a problem with your printer, computer, or mobile phone, we can fix it.</p>
    <p class="blue">Click an icon above to discover how we can help.<br>
Or<br>
Give us a call at (615) 618-3085</p>
</div>

<div class="icon-clickers">
    <div class="printer">
        <?php echo wp_get_attachment_image(47, 'full' ); ?>
    </div>
    <div class="printer-btn">
        <a class="btn" href="/capitalcitycomputer/services/printers">Learn More About Our Printer Installation & Repair</a>
    </div>
    <div class="pc">
        <?php echo wp_get_attachment_image(48, 'full' ); ?>
    </div>
    <div class="pc-btns">
        <a class="btn" href="/capitalcitycomputer/services/computer-speedup/">Read About How We Can Speed Up Your PC Or Laptop</a>
        <div class="break"></div>
        <p>Or</p>
        <div class="break"></div>
        <a class="btn" href="/capitalcitycomputer/services/computer-repair/">See How We Can Repair A Broken PC Or Laptop</a>
    </div>
    <div class="phone">
        <?php echo wp_get_attachment_image(49, 'full' ); ?>
    </div>
    <div class="phone-btn">
    <a class="btn" href="/capitalcitycomputer/services/phones">Learn More About Our Mobile Phone Services</a>
    </div>
</div>

<div class="final-caller">
    <p class="hope">We Hope You Choose Us</p>
    <p>You Won't Regret It</p>

    <div class="btn-wrapper">
        <a class="btn-white" href=""><p>Request A Quote Today</p></a>
    </div>
</div>

</div>

<?php get_footer(); ?>