// Efecto de navbar al hacer scroll
        $(window).scroll(function() {
            if ($(window).scrollTop() > 50) {
                $('.navbar-custom').addClass('navbar-scrolled');
            } else {
                $('.navbar-custom').removeClass('navbar-scrolled');
            }
        });