jQuery(document).ready(function($) {
    var $list = $('#gk-faq-items-list');

    // Make list sortable
    if ($list.length) {
        $list.sortable({
            handle: '.gk-faq-drag-handle',
            axis: 'y',
            opacity: 0.8
        });
    }

    // Add new FAQ item
    $('#gk-faq-add-btn').on('click', function(e) {
        e.preventDefault();
        var template = `
            <li class="gk-faq-item">
                <span class="gk-faq-drag-handle">☰</span>
                <div class="gk-faq-inputs">
                    <input type="text" name="_gk_faq_q[]" value="" placeholder="Question" class="gk-faq-q-input" />
                    <textarea name="_gk_faq_a[]" placeholder="Answer" rows="2"></textarea>
                </div>
                <button type="button" class="button gk-faq-remove-btn">Remove</button>
            </li>
        `;
        $list.append(template);
    });

    // Remove FAQ item
    $list.on('click', '.gk-faq-remove-btn', function(e) {
        e.preventDefault();
        $(this).closest('.gk-faq-item').remove();
    });
});
