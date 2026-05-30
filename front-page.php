<?php get_header(); ?>

<div class="hero-container" id="hero">
    <div class="background-layer" id="bg-layer"></div>
    <div id="transition-overlay"></div>

    <div class="content-active" id="active-content">
        <h1 id="heading">Ancient<br>Wonders</h1>
        <p id="subheading">Discover the mesmerizing rock-cut architecture of Petra, a testament to ancient Nabataean
            ingenuity.</p>
        <button class="btn-explore" id="explore-btn-hero">Explore</button>
    </div>

    <div class="slider-wrapper">
        <div class="cards-list" id="cards-list">
            <!-- Cards will be injected by JS -->
        </div>
    </div>
</div>

<div id="detail-view">
    <button class="btn-back" id="close-detail">Back</button>
    <div class="detail-hero" id="detail-img"></div>
    <div class="detail-content">
        <h2 id="detail-title">Destination Name</h2>
        <div id="detail-paragraphs">
            <!-- Paragraphs will be injected -->
        </div>
    </div>
</div>

<?php get_footer(); ?>