(function ($) {
    'use strict';

    // ─────────────────────────────────────
    // STATE
    // ─────────────────────────────────────
    let currentPage     = 1;
    let currentCategory = 'all';
    let maxPages        = parseInt($('#load-more-btn').data('max')) || 1;
    let isLoading       = false;

    const $grid       = $('#services-grid');
    const $loadMoreBtn = $('#load-more-btn');
    const $loadMoreWrap = $('#load-more-wrap');
    const $noResults  = $('#services-no-results');

    // ─────────────────────────────────────
    // HELPER: Update Load More button visibility
    // ─────────────────────────────────────
    function updateLoadMoreBtn(currentPage, maxPages) {
        if (currentPage >= maxPages) {
            $loadMoreWrap.hide();
        } else {
            $loadMoreWrap.show();
        }
    }

    // ─────────────────────────────────────
    // HELPER: AJAX request
    // ─────────────────────────────────────
    function fetchServices(page, category, append) {
        if (isLoading) return;
        isLoading = true;

        $loadMoreBtn.prop('disabled', true).addClass('is-loading');

        $.ajax({
            url:    servicesAjax.ajaxurl,
            type:   'POST',
            data: {
                action:   'load_more_services',
                nonce:    servicesAjax.nonce,
                page:     page,
                category: category,
            },
            success: function (response) {
                if (response.success) {
                    const data = response.data;

                    if (data.posts) {
                        $noResults.hide();

                        if (append) {
                            $grid.append(data.posts);
                        } else {
                            $grid.html(data.posts);
                        }

                        // Re-trigger animations on newly appended cards
                        $grid.find('.service-card').each(function (i) {
                            $(this).css('animation-delay', (i * 0.06) + 's');
                        });

                        maxPages    = parseInt(data.max) || 1;
                        currentPage = parseInt(data.current);

                        updateLoadMoreBtn(currentPage, maxPages);
                        $loadMoreBtn.data('page', currentPage);
                        $loadMoreBtn.data('max', maxPages);

                    } else {
                        // No posts returned
                        if (!append) {
                            $grid.empty();
                            $noResults.show();
                        }
                        $loadMoreWrap.hide();
                    }
                }
            },
            error: function (err) {
                console.error('Services AJAX error:', err);
            },
            complete: function () {
                isLoading = false;
                $loadMoreBtn.prop('disabled', false).removeClass('is-loading');
            }
        });
    }

    // ─────────────────────────────────────
    // 1. FILTER TABS
    // ─────────────────────────────────────
    $(document).on('click', '.filter-tab', function () {
        const $tab    = $(this);
        const category = $tab.data('category');

        // Already active? Do nothing.
        if ($tab.hasClass('filter-tab--active') && category === currentCategory) return;

        // Update active state
        $('.filter-tab').removeClass('filter-tab--active').attr('aria-selected', 'false');
        $tab.addClass('filter-tab--active').attr('aria-selected', 'true');

        // Reset state for new category
        currentCategory = category;
        currentPage     = 1;

        // Fetch first page of new category (replace grid)
        fetchServices(currentPage, currentCategory, false);
    });

    // ─────────────────────────────────────
    // 2. LOAD MORE BUTTON
    // ─────────────────────────────────────
    $loadMoreBtn.on('click', function () {
        const nextPage = currentPage + 1;
        fetchServices(nextPage, currentCategory, true);
    });

    // ─────────────────────────────────────
    // 3. INITIAL STATE: hide button if only 1 page
    // ─────────────────────────────────────
    updateLoadMoreBtn(currentPage, maxPages);

})(jQuery);