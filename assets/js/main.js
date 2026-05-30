// Use the data provided by WordPress or fallback to defaults
const destinations = typeof sliderData !== 'undefined' ? [
    {
        name: "Petra",
        location: "JORDAN",
        heading: sliderData.destinations_custom.petra.heading || "Ancient<br>Wonders",
        sub: sliderData.destinations_custom.petra.sub || "Discover the mesmerizing rock-cut architecture of Petra, a testament to ancient Nabataean ingenuity.",
        bg: sliderData.destinations_custom.petra.bg || sliderData.assets_url + "images/petra-bg.png",
        card: sliderData.destinations_custom.petra.card || sliderData.assets_url + "images/petra-card.png",
        link: sliderData.page_urls.jordan || "#",
        desc: [
            "Petra, originally known to its inhabitants as Raqmu, is a historic and archaeological city in southern Jordan. It is adjacent to the mountain of Jabal Al-Madbah, in a basin surrounded by mountains forming the eastern flank of the Arabah valley that runs from the Dead Sea to the Gulf of Aqaba.",
            "The area around Petra has been inhabited from as early as 7000 BC, and the Nabataeans might have settled in what would become the capital city of their kingdom as early as the 4th century BC. Archaeological work only discovered Nabataean presence dating back to the second century BC, by which time Petra had become their capital.",
            "The Nabataeans were nomadic Arabs who invested in Petra's proximity to the incense trade routes by establishing it as a major regional trading hub. The city is famous for its rock-cut architecture and water conduit system. Petra is also called the 'Rose City' because of the color of the stone from which it is carved."
        ]
    },
    {
        name: "Cappadocia",
        location: "TURKEY",
        heading: sliderData.destinations_custom.cappadocia.heading || "Fairy<br>Chimneys",
        sub: sliderData.destinations_custom.cappadocia.sub || "Soar above the surreal landscape of Cappadocia, where ancient cave dwellings meet the sky.",
        bg: sliderData.destinations_custom.cappadocia.bg || sliderData.assets_url + "images/cappadocia-bg.png",
        card: sliderData.destinations_custom.cappadocia.card || sliderData.assets_url + "images/cappadocia-card.png",
        link: sliderData.page_urls.turkey || "#",
        desc: [
            "Cappadocia is a historical region in Central Anatolia, Turkey. It is best known for its unique 'fairy chimneys'—tall, cone-shaped rock formations clustered in Monks Valley, Göreme and elsewhere. These surreal landscapes were formed by volcanic eruptions millions of years ago.",
            "The region is also famous for its Bronze Age homes carved into valley walls by troglodytes (cave dwellers) and later used as refuges by early Christians. The rock-cut churches featuring Byzantine frescoes are a testament to the area's rich religious history.",
            "Today, Cappadocia is a world-renowned destination for hot air ballooning. At sunrise, hundreds of colorful balloons drift over the valleys, providing breathtaking views of the rippling rock formations and subterranean cities like Kaymakli and Derinkuyu."
        ]
    },
    {
        name: "Santorini",
        location: "GREECE",
        heading: sliderData.destinations_custom.santorini.heading || "Azure<br>Dreams",
        sub: sliderData.destinations_custom.santorini.sub || "Lose yourself in the whitewashed beauty of Santorini, overlooking the shimmering Aegean Sea.",
        bg: sliderData.destinations_custom.santorini.bg || sliderData.assets_url + "images/santorini-bg.png",
        card: sliderData.destinations_custom.santorini.card || sliderData.assets_url + "images/santorini-card.png",
        link: sliderData.page_urls.greece || "#",
        desc: [
            "Santorini is one of the Cyclades islands in the Aegean Sea. It was devastated by a volcanic eruption in the 16th century BC, forever shaping its rugged landscape. The iconic whitewashed, cubiform houses of its two principal towns, Fira and Oia, cling to cliffs above an underwater caldera.",
            "The island is famous for its spectacular sunsets, which draw travelers from all over the world to the village of Oia. Its unique volcanic beaches, including the Red Beach and the Black Pebble beach of Kamari, offer a stark and beautiful contrast to the deep blue sea.",
            "Beyond its views, Santorini is a land of tradition and flavor. From the ancient ruins of Akrotiri—often called the 'Minoan Pompeii'—to its world-class Assyrtiko wines, the island offers a deep cultural experience rooted in its resilient volcanic history."
        ]
    },
    {
        name: "Bali",
        location: "INDONESIA",
        heading: sliderData.destinations_custom.bali.heading || "Island<br>Paradise",
        sub: sliderData.destinations_custom.bali.sub || "Experience the lush jungles and spiritual serenity of Bali, the Island of the Gods.",
        bg: sliderData.destinations_custom.bali.bg || sliderData.assets_url + "images/bali-bg.png",
        card: sliderData.destinations_custom.bali.card || sliderData.assets_url + "images/bali-card.png",
        link: sliderData.page_urls.indonesia || "#",
        desc: [
            "Bali is a province of Indonesia and the westernmost of the Lesser Sunda Islands. Known as the 'Island of the Gods,' Bali is famous for its highly developed arts, including traditional and modern dance, sculpture, painting, leather, metalworking, and music.",
            "The island's landscape is a diverse mix of lush tropical rainforests, terraced rice paddies, and volcanic mountains. Spiritual landmarks like the cliffside Uluwatu Temple and the iconic Tanah Lot illustrate the deep-rooted Hindu culture that defines Balinese life.",
            "Whether you're seeking the surf of the south, the creative pulse of Ubud, or the tranquil beaches of the north, Bali offers a sensory journey. Its warm hospitality and vibrant ceremonies make it a destination that touches the soul of every traveler."
        ]
    }
] : [
    {
        name: "Petra",
        location: "JORDAN",
        heading: "Ancient<br>Wonders",
        sub: "Discover the mesmerizing rock-cut architecture of Petra, a testament to ancient Nabataean ingenuity.",
        bg: "assets/images/petra-bg.png",
        card: "assets/images/petra-card.png",
        link: "#",
        desc: [
            "Petra, originally known to its inhabitants as Raqmu, is a historic and archaeological city in southern Jordan. It is adjacent to the mountain of Jabal Al-Madbah, in a basin surrounded by mountains forming the eastern flank of the Arabah valley that runs from the Dead Sea to the Gulf of Aqaba.",
            "The area around Petra has been inhabited from as early as 7000 BC, and the Nabataeans might have settled in what would become the capital city of their kingdom as early as the 4th century BC. Archaeological work only discovered Nabataean presence dating back to the second century BC, by which time Petra had become their capital.",
            "The Nabataeans were nomadic Arabs who invested in Petra's proximity to the incense trade routes by establishing it as a major regional trading hub. The city is famous for its rock-cut architecture and water conduit system. Petra is also called the 'Rose City' because of the color of the stone from which it is carved."
        ]
    },
    {
        name: "Cappadocia",
        location: "TURKEY",
        heading: "Fairy<br>Chimneys",
        sub: "Soar above the surreal landscape of Cappadocia, where ancient cave dwellings meet the sky.",
        bg: "assets/images/cappadocia-bg.png",
        card: "assets/images/cappadocia-card.png",
        link: "#",
        desc: [
            "Cappadocia is a historical region in Central Anatolia, Turkey. It is best known for its unique 'fairy chimneys'—tall, cone-shaped rock formations clustered in Monks Valley, Göreme and elsewhere. These surreal landscapes were formed by volcanic eruptions millions of years ago.",
            "The region is also famous for its Bronze Age homes carved into valley walls by troglodytes (cave dwellers) and later used as refuges by early Christians. The rock-cut churches featuring Byzantine frescoes are a testament to the area's rich religious history.",
            "Today, Cappadocia is a world-renowned destination for hot air ballooning. At sunrise, hundreds of colorful balloons drift over the valleys, providing breathtaking views of the rippling rock formations and subterranean cities like Kaymakli and Derinkuyu."
        ]
    },
    {
        name: "Santorini",
        location: "GREECE",
        heading: "Azure<br>Dreams",
        sub: "Lose yourself in the whitewashed beauty of Santorini, overlooking the shimmering Aegean Sea.",
        bg: "assets/images/santorini-bg.png",
        card: "assets/images/santorini-card.png",
        link: "#",
        desc: [
            "Santorini is one of the Cyclades islands in the Aegean Sea. It was devastated by a volcanic eruption in the 16th century BC, forever shaping its rugged landscape. The iconic whitewashed, cubiform houses of its two principal towns, Fira and Oia, cling to cliffs above an underwater caldera.",
            "The island is famous for its spectacular sunsets, which draw travelers from all over the world to the village of Oia. Its unique volcanic beaches, including the Red Beach and the Black Pebble beach of Kamari, offer a stark and beautiful contrast to the deep blue sea.",
            "Beyond its views, Santorini is a land of tradition and flavor. From the ancient ruins of Akrotiri—often called the 'Minoan Pompeii'—to its world-class Assyrtiko wines, the island offers a deep cultural experience rooted in its resilient volcanic history."
        ]
    },
    {
        name: "Bali",
        location: "INDONESIA",
        heading: "Island<br>Paradise",
        sub: "Experience the lush jungles and spiritual serenity of Bali, the Island of the Gods.",
        bg: "assets/images/bali-bg.png",
        card: "assets/images/bali-card.png",
        link: "#",
        desc: [
            "Bali is a province of Indonesia and the westernmost of the Lesser Sunda Islands. Known as the 'Island of the Gods,' Bali is famous for its highly developed arts, including traditional and modern dance, sculpture, painting, leather, metalworking, and music.",
            "The island's landscape is a diverse mix of lush tropical rainforests, terraced rice paddies, and volcanic mountains. Spiritual landmarks like the cliffside Uluwatu Temple and the iconic Tanah Lot illustrate the deep-rooted Hindu culture that defines Balinese life.",
            "Whether you're seeking the surf of the south, the creative pulse of Ubud, or the tranquil beaches of the north, Bali offers a sensory journey. Its warm hospitality and vibrant ceremonies make it a destination that touches the soul of every traveler."
        ]
    }
];

let currentIndex = 0;
const total = destinations.length;
let isAnimating = false;

const bgLayer = document.getElementById('bg-layer');
const overlay = document.getElementById('transition-overlay');
const heading = document.getElementById('heading');
const subheading = document.getElementById('subheading');
const activeContent = document.getElementById('active-content');
const cardsList = document.getElementById('cards-list');
const pagination = document.getElementById('pagination');
const nextBtn = document.getElementById('next-btn');
const prevBtn = document.getElementById('prev-btn');
const exploreBtnHero = document.getElementById('explore-btn-hero');

// Detail View Elements
const detailView = document.getElementById('detail-view');
const closeDetail = document.getElementById('close-detail');
const detailImg = document.getElementById('detail-img');
const detailTitle = document.getElementById('detail-title');
const detailParagraphs = document.getElementById('detail-paragraphs');

function init() {
    if (!bgLayer) return;

    bgLayer.style.backgroundImage = `url('${destinations[0].bg}')`;

    // Initial render: all cards except the active one (Petra starts active)
    for (let i = 1; i <= total; i++) {
        const destIndex = (currentIndex + i) % total;
        const dest = destinations[destIndex];
        createCard(dest);
    }
    activeContent.classList.add('animate-active');

    // Explore button shows detail of current background
    exploreBtnHero.onclick = () => showDetail(currentIndex);
    closeDetail.onclick = hideDetail;
}

function createCard(dest) {
    const card = document.createElement('div');
    card.className = 'card';
    card.style.backgroundImage = `url('${dest.card}')`;
    card.dataset.index = destinations.indexOf(dest);
    card.innerHTML = `
        <div class="card-info">
            <span class="location-pin">📍</span> ${dest.location}
        </div>
    `;

    // Clicking a card now shows its detail view
    card.onclick = (e) => {
        const idx = parseInt(card.dataset.index);
        // If it's a WP page link, navigate to it instead of showing internal detail?
        // User said: "Each slider card must link to its respective WordPress page."
        if (destinations[idx].link && destinations[idx].link !== "#") {
            window.location.href = destinations[idx].link;
        } else {
            showDetail(idx);
        }
        e.stopPropagation();
    };

    cardsList.appendChild(card);
    return card;
}

function showDetail(index) {
    if (isAnimating) return;
    const dest = destinations[index];

    // If there's a specific link, we might want to navigate
    if (dest.link && dest.link !== "#" && index !== currentIndex) {
        window.location.href = dest.link;
        return;
    }

    detailTitle.innerText = dest.name;
    detailImg.style.backgroundImage = `url('${dest.bg}')`;
    detailParagraphs.innerHTML = dest.desc.map(p => `<p>${p}</p>`).join('');

    detailView.classList.add('active');
    document.body.style.overflow = 'auto'; // allow scroll
}

function hideDetail() {
    detailView.classList.remove('active');
    document.body.style.overflow = 'hidden';
}

function updateSlider(direction = 'next') {
    if (isAnimating) return;
    isAnimating = true;

    const cards = document.querySelectorAll('.card');

    if (direction === 'next') {
        const expandingCard = cards[0];
        const nextIndex = parseInt(expandingCard.dataset.index);
        const activeDest = destinations[nextIndex];

        const rect = expandingCard.getBoundingClientRect();

        // 1. Create Clone for expansion at root level
        const clone = document.createElement('div');
        clone.className = 'expansion-clone';
        clone.style.backgroundImage = `url('${activeDest.bg}')`;
        clone.style.width = rect.width + 'px';
        clone.style.height = rect.height + 'px';
        clone.style.top = rect.top + 'px';
        clone.style.left = rect.left + 'px';
        overlay.appendChild(clone);

        // 2. Slide cards list
        const cardWidth = rect.width;
        const gap = 30;
        cardsList.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
        cardsList.style.transform = `translateX(-${cardWidth + gap}px)`;

        // 3. Animate clone expansion
        requestAnimationFrame(() => {
            clone.classList.add('active');
        });

        // 3b. Instantly fade out the card in the slider so it doesn't slide left
        expandingCard.style.transition = 'all 0.4s ease';
        expandingCard.style.opacity = '0';
        expandingCard.style.transform = 'scale(1.1)';

        activeContent.classList.remove('animate-active');

        setTimeout(() => {
            // 4. Update core UI
            currentIndex = nextIndex;
            bgLayer.style.backgroundImage = `url('${activeDest.bg}')`;
            heading.innerHTML = activeDest.heading;
            subheading.innerText = activeDest.sub;
            pagination.innerText = `0${currentIndex + 1} / 0${total}`;

            // 5. THE CHAIN LOOP: Move first card to end
            cardsList.style.transition = 'none';
            cardsList.style.transform = 'translateX(0)';

            // Reset card style before appending
            expandingCard.style.transition = 'none';
            expandingCard.style.opacity = '1';
            expandingCard.style.transform = 'none';
            cardsList.appendChild(expandingCard);

            activeContent.classList.add('animate-active');

            // Cleanup clone
            setTimeout(() => {
                clone.style.opacity = '0';
                setTimeout(() => clone.remove(), 500);
                isAnimating = false;
            }, 100);
        }, 900);

    } else {
        // Prev logic - reverse the chain loop
        const lastCard = cards[cards.length - 1];
        const prevIndex = (currentIndex - 1 + total) % total;
        const prevDest = destinations[prevIndex];

        // Prep slider for reverse slide
        const cardWidth = cards[0].offsetWidth;
        const gap = 30;

        cardsList.style.transition = 'none';
        cardsList.style.transform = `translateX(-${cardWidth + gap}px)`;
        cardsList.prepend(lastCard);

        activeContent.classList.remove('animate-active');
        bgLayer.style.filter = 'brightness(0.5) scale(1.05)';

        setTimeout(() => {
            cardsList.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
            cardsList.style.transform = 'translateX(0)';

            currentIndex = prevIndex;
            bgLayer.style.backgroundImage = `url('${prevDest.bg}')`;
            heading.innerHTML = prevDest.heading;
            subheading.innerText = prevDest.sub;
            pagination.innerText = `0${currentIndex + 1} / 0${total}`;

            bgLayer.style.filter = 'brightness(1) scale(1)';
            activeContent.classList.add('animate-active');

            setTimeout(() => {
                isAnimating = false;
            }, 800);
        }, 50);
    }
}

if (nextBtn) nextBtn.onclick = () => updateSlider('next');
if (prevBtn) prevBtn.onclick = () => updateSlider('prev');

init();
