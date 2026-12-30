$(function () {
    $('[data-confirm]').on('click', function (event) {
        const message = $(this).data('confirm') || 'Are you sure you want to continue?';
        if (!window.confirm(message)) event.preventDefault();
    });

    $('[data-filter]').on('input change', function () {
        const selector = $(this).data('filter');
        const query = String($(this).val() || '').toLowerCase().trim();
        $(selector).each(function () {
            const text = String($(this).data('search') || $(this).text()).toLowerCase();
            $(this).toggle(text.includes(query));
        });
    });

    const today = new Date().toISOString().slice(0, 10);
    $('input[type="date"][data-no-past]').attr('min', today);
});
