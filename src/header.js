jQuery(document).ready(function ($) {
    var $menuContainer = $('.menu-container');
    var $menu = $('.menu');
    var $closeBtn = $('.menu-close');
    var $hamburger = $('.hamburger');

    function openMenu() {
        $menuContainer.removeClass('invisible').addClass('visible-inline-flex');
        $menu.removeClass('closed').addClass('open');
    }

    function closeMenu() {
        $menuContainer.removeClass('visible-inline-flex').addClass('invisible');
        $menu.removeClass('open').addClass('closed');
    }

    $hamburger.on('click', openMenu);
    $closeBtn.on('click', closeMenu);
});
