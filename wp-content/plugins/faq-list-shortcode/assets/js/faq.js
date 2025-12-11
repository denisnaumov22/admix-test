jQuery(function($) {
    // Accordion/spoiler behavior for FAQ items
    $(document).on('click', '.faq-item-header', function() {
        const $item = $(this).closest('.faq-item');
        const $content = $item.find('.faq-item-content');
        const isOpen = $item.hasClass('is-open');

        $('.faq-item.is-open').not($item).each(function() {
            $(this).removeClass('is-open');
            $(this).find('.faq-item-content').stop(true, true).slideUp(200);
        });

        $item.toggleClass('is-open', !isOpen);
        $content.stop(true, true).slideToggle(200);
    });

    // AJAX
    $('#faq-ajax-button').on('click', function(e) {
        e.preventDefault();

        const $button = $(this);

        $.post(FAQ_AJAX.ajax_url, {
            action: 'load_faq_ajax',
            nonce: FAQ_AJAX.nonce
        }, function(response) {
            if (response) {
                $('#faq-ajax-container').html(response);
                $button.remove();
            }
        });
    });
});
