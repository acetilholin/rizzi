$(window).on('load', function () {
    $('.loader .inner').fadeOut(250, function () {
        $('nav').removeClass('opacity');
        $('.loader').fadeOut(400);
        setTimeout(function () {
            if (!Cookies.get('cookieConsent')) {
                $('.cookie-consent').addClass('cookies-show');
                $('#agreeOnCookies').on('click', function () {
                    $('.cookie-consent').removeClass('cookies-show');
                    Cookies.set('cookieConsent', 'true', {expires: 365})
                });
            }
        }, 1000)
    });
    $('.items').isotope({
        filter: '*',
        animationOptions: {
            duration: 1500,
            easing: 'linear',
            queue: false
        }
    })
});

$(document).ready(function () {
    $(document).click(function (event) {
        var clickover = $(event.target);
        var _opened = $(".navbar-collapse").hasClass("show");
        if (_opened === true && !clickover.hasClass("navbar-toggler")) {
            $(".navbar-toggler").click();
        }
    });
});

$(function () {
    $("#message").fadeTo(4000, 500).slideUp(500, function () {
        $("#message").slideUp(500);
    });
});

$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.navbar').addClass('solid');
            $('.brand,.h1').addClass('brand-resize')
        } else {
            $('.navbar').removeClass('solid');
            $('.brand, .h1').removeClass('brand-resize')
        }

        if (navigator.userAgent.match(/i(Phone|Pad)/i) || navigator.userAgent.match(/Android/i)) {
            if ($(this).scrollTop() > 5) {
                $('.navbar').addClass('solid');
                $('.brand,.h1').addClass('brand-resize')
            } else {
                $('.navbar').removeClass('solid');
                $('.brand, .h1').removeClass('brand-resize')
            }
        }
    });
});

$(document).ready(function () {
    $("#back2Top").click(function (event) {
        event.preventDefault();
        $("html, body").animate({scrollTop: 0}, "slow");
        return false;
    });

});

$(document).ready(function () {
    var $carousel = $("#offers-carousel");
    var count = $carousel.children().length;

    $carousel.owlCarousel({
        items: 3,
        loop: count > 3,
        autoplay: count > 3,
        autoplayHoverPause: true,
        smartSpeed: 1700,
        mouseDrag: count > 3,
        touchDrag: count > 3,
        dots: count > 3,
        responsive: {
            0:   { items: 1, loop: count > 1, autoplay: count > 1, mouseDrag: count > 1, touchDrag: count > 1, dots: count > 1 },
            576: { items: 2, loop: count > 2, autoplay: count > 2, mouseDrag: count > 2, touchDrag: count > 2, dots: count > 2 },
            768: { items: 3, loop: count > 3, autoplay: count > 3, mouseDrag: count > 3, touchDrag: count > 3, dots: count > 3 }
        }
    });
});


/*$(document).ready(function () {
    $("#offers-carousel").owlCarousel({
            items: 3,
            autoplay: true,
            smartSpeed: 1700,
            loop: true,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 2
                },
                768: {
                    items: 3
                }
            }
        }
    );
});*/

$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 600) {
            $('.icon').addClass('icon-visible');
            $('.toTop').addClass('toTop-opacity');
        } else {
            $('.icon').removeClass('icon-visible');
            $('.toTop').removeClass('toTop-opacity');
        }
    })
});

$(document).ready(function () {
    $(window).scroll(function () {
        $('.mouse').css('opacity', 1 - $(window).scrollTop() / 250);
    });

    $('.gallery-list-item').click(function () {
        let value = $(this).attr('data-filter');
        if (value === 'all') {
            $('.filter').show(300);
        } else {
            $('.filter').not('.' + value).hide(300)
            $('.filter').filter('.' + value).show(300)
        }

        $('.gallery-list-item').click(function () {
            $(this).addClass('active-item').siblings().removeClass('active-item')
        })
    });

    $("a").on('click', function (event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;

            $('html, body').animate({
                scrollTop: $(hash).offset().top
            }, 800, function () {
                window.location.hash = hash;
            });
        }
    });

    $('[data-fancybox]').fancybox({
        gutter: 50,
        keyboard: true,
        preventCaptionOverlap: true,
        arrows: true
    })


    $('#filters a').click(function () {
        $('#filters .current').removeClass('current')
        $(this).addClass('current')
        var selector = $(this).attr('data-filter')
        $('.items').isotope({
            filter: selector,
            animationOptions: {
                duration: 1500,
                easing: 'linear',
                queue: false
            }
        })
        return false
    })
});

// Offer cards: long text is clamped, "più" opens the whole card in a modal
function toggleOfferMore() {
    $('#offers-carousel .card.is-menu').each(function () {
        var text = $(this).find('.card-text').get(0);
        var clamped = !!text && text.scrollHeight > text.clientHeight + 1;
        $(this).find('.card-text').toggleClass('is-clamped', clamped);
        $(this).find('.btn-more').toggleClass('d-none', !clamped);
    });
}

$(window).on('load resize', toggleOfferMore);
$(document).ready(function () {
    setTimeout(toggleOfferMore, 0);
});

$(document).on('click', '.btn-more', function () {
    var $card = $(this).closest('.card');
    $('#offer-title').text($.trim($card.find('.card-header').text()));
    var $body = $('#offer .offer-modal-body').html($card.find('.card-details').html());
    // drop empty paragraphs left over from the editor
    $body.find('p, div').filter(function () {
        return !$.trim($(this).text()) && !$(this).find('ul, ol, img').length && !$(this).hasClass('border-bottom');
    }).remove();
    $('#offer').modal('show');
});
