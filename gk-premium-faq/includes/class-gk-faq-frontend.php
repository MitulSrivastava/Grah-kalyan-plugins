<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GK_FAQ_Frontend {

    public function render_faq_section() {
        $items_json = get_option( 'gk_global_faqs', '' );
        $items = json_decode( $items_json, true );

        if ( ! is_array( $items ) || empty( $items ) ) {
            $items = [
                [ 'q' => 'Why book this pooja online?', 'a' => 'Book sacred temple poojas from anywhere and receive divine blessings through authentic Vedic rituals performed by verified pandits.' ],
                [ 'q' => 'Will I receive pooja updates?', 'a' => 'Yes. Devotees receive pooja photos, videos, or ritual updates after completion for complete transparency.' ],
                [ 'q' => 'How is the pooja performed?', 'a' => 'Temple pandits perform the pooja using your submitted name and sankalp details according to Vedic traditions.' ],
                [ 'q' => 'What should I do on the day of the pooja?', 'a' => 'Maintain a peaceful and devotional mindset. You may join the ritual spiritually through prayer and meditation from home.' ],
                [ 'q' => 'Is prasad included?', 'a' => 'Selected poojas may include prasad delivery depending on the temple and package selected.' ],
                [ 'q' => 'Are the pandits verified?', 'a' => 'Yes. All poojas are conducted by experienced and verified temple pandits.' ],
                [ 'q' => 'How long does the pooja take?', 'a' => 'Most poojas are completed within the scheduled temple muhurat and updates are usually shared shortly after.' ],
                [ 'q' => 'Will I receive a recording of the pooja?', 'a' => 'Many poojas include photos or video recordings based on temple availability.' ],
                [ 'q' => 'What will be done in this pooja?', 'a' => 'The ritual may include mantra chanting, sankalp, aarti, offerings, and prayers dedicated to the deity.' ],
                [ 'q' => 'How many devotees have booked poojas?', 'a' => 'Thousands of devotees trust online pooja services to participate in sacred temple rituals across India.' ]
            ];
        }

        ?>
        <style>
            .gkf-wrap{max-width:100%;margin:24px 0;padding:0}
            .gkf-title{font-size:20px!important;font-weight:700!important;color:#6B1313!important;background:none!important;margin:0 0 12px 0!important;padding:0!important;line-height:1.4!important;border:none!important;text-transform:none!important;letter-spacing:0!important}
            .gkf-list{border-top:1px solid #ddd}
            .gkf-row{border-bottom:1px solid #ddd;background:none!important}
            .gkf-q{width:100%;display:flex!important;justify-content:space-between!important;align-items:center!important;gap:12px;padding:16px 0!important;margin:0!important;background:none!important;border:none!important;border-radius:0!important;cursor:pointer;text-align:left!important;outline:none!important;box-shadow:none!important;-webkit-appearance:none;appearance:none}
            .gkf-q span{font-size:15px!important;font-weight:700!important;color:#222!important;line-height:1.5!important;background:none!important;text-transform:none!important;letter-spacing:0!important}
            .gkf-q:hover span{color:#000!important}
            .gkf-chevron{flex-shrink:0;width:14px!important;height:14px!important;color:#999!important;transition:transform .25s ease;background:none!important;border:none!important}
            .gkf-row.open .gkf-chevron{transform:rotate(180deg)}
            .gkf-a{display:none;padding:0 0 16px 0}
            .gkf-row.open .gkf-a{display:block}
            .gkf-a p{margin:0!important;padding:0!important;font-size:14px!important;font-weight:400!important;color:#555!important;line-height:1.7!important;background:none!important;text-transform:none!important}
            @media(max-width:767px){
                .gkf-wrap{margin:16px 0}
                .gkf-title{font-size:18px!important}
                .gkf-q{padding:14px 0!important}
                .gkf-q span{font-size:14px!important}
                .gkf-a p{font-size:13px!important}
            }
        </style>

        <div class="gkf-wrap">
            <h2 class="gkf-title">Know More About Your Pooja</h2>
            <div class="gkf-list">
                <?php foreach ( $items as $index => $item ) : ?>
                    <div class="gkf-row" id="gkf-row-<?php echo $index; ?>">
                        <button class="gkf-q" type="button" onclick="gkfToggle(<?php echo $index; ?>)">
                            <span><?php echo esc_html( $item['q'] ); ?></span>
                            <svg class="gkf-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="gkf-a">
                            <p><?php echo esc_html( $item['a'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <script>
        function gkfToggle(idx){
            var rows=document.querySelectorAll('.gkf-row');
            for(var i=0;i<rows.length;i++){
                if(i===idx){
                    rows[i].classList.toggle('open');
                }else{
                    rows[i].classList.remove('open');
                }
            }
        }
        </script>
        <?php
    }
}
