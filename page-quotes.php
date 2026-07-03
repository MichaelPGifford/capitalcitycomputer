<?php get_header(); ?>

<div class="subheader quotes-subheader">
    <?php
        get_template_part( 'template-parts/subheader', null, array( 
            'img' => 43
        )); 
    ?>
    <p>Schedule An Appointment Today</p>
</div>

<div class="quote-container">
        <div class="quote-system">
            <div class="quote-system-header">
                <p>Residential Express Quote</p>
            </div>

            <form class="quote-system-form">
                <p>Customer Info</p>
                <div>
                    <input type="name" placeholder="First Name"></input>
                    <input type="name" placeholder="Last Name"></input>
                    <div class="break"></div>
                    <input type="phone" placeholder="Phone Number"></input>
                </div>
                <div>
                    <input class="address" type="address" placeholder="Street Address"></input>
                    <input type="city" placeholder="City"></input>
                </div>
                <div>
                    <select>
                        <option value="" disabled selected>State</option>
                    </select>
                    <input class="zipcode" type="zipcode" placeholder="Zipcode"></input>
                    <div class="blank"></div>
                </div>
                <p>Job Description</p>
                <div class="checkbox-container">
                    <div>
                        <input type="checkbox">
                        <span>Computer Repair</span>
                    </div>

                    <div>
                        <input type="checkbox">
                        <span>Computer Cleanup/Speed Upgrade</span>
                    </div>

                    <div>
                        <input type="checkbox">
                        <span>Printer Installation & Repair</span>
                    </div>
                </div>
                <div class="checkbox-container">
                    <div>
                        <input type="checkbox">
                        <span>Web Development</span>
                    </div>
                </div>

                <div class="submit-btn">
                    <input class="btn" type="submit" value="Schedule Your Appointment">
                </div>
            </form>
        </div>
</div>

<?php get_footer(); ?>