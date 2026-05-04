<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .news-carousel {
        background: #fdfdfd;
        padding: 5rem 0;
        margin: 0;
        overflow: hidden;
    }
    .news-carousel__container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    .news-carousel__title {
        text-align: center;
        color: #1a1a1a;
        font-size: 2.5rem;
        margin-bottom: 3.5rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .news-carousel__wrapper {
        position: relative;
        margin: 0 -1rem;
    }
    .news-carousel__track-container {
        overflow: hidden;
    }
    .news-carousel__track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .news-carousel__item {
        min-width: 100%;
        padding: 0 1rem;
        box-sizing: border-box;
    }
    @media (min-width: 768px) { .news-carousel__item { min-width: 50%; } }
    @media (min-width: 1024px) { .news-carousel__item { min-width: 33.333%; } }

    .news-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.4s ease;
        border: 1px solid #eee;
    }
    .news-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 102, 204, 0.15);
        border-color: rgba(0, 102, 204, 0.2);
    }
    .news-card__image-container {
        position: relative;
        height: 220px;
        overflow: hidden;
    }
    .news-card__image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .news-card:hover .news-card__image {
        transform: scale(1.1);
    }
    .news-card__date {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        padding: 8px 12px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        z-index: 2;
    }
    .news-card__date .day {
        font-size: 1.2rem;
        font-weight: 800;
        display: block;
        line-height: 1;
        color: #1a202c;
    }
    .news-card__date .month {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #0066CC;
        margin-top: 3px;
        display: block;
    }
    .news-card__content {
        padding: 1.8rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .news-card__title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2d3436;
        line-height: 1.4;
    }
    .news-card__text {
        color: #636e72;
        line-height: 1.7;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }
    .news-card__link {
        color: #0066CC;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: color 0.3s ease;
    }
    .news-card__link:hover {
        color: #004c99;
    }

    .news-carousel__controls {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        margin-top: 3rem;
    }
    .news-carousel__btn {
        background: #0066CC;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
    }
    .news-carousel__btn:hover {
        background: #004c99;
        transform: scale(1.1);
    }
    .news-carousel__dots {
        display: flex;
        gap: 0.8rem;
    }
    .news-carousel__dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #ddd;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .news-carousel__dot--active {
        background: #0066CC;
        width: 25px;
        border-radius: 10px;
    }
    /* Fallback Image Placeholder */
    .news-card__img-placeholder {
        width: 100%;
        height: 100%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 0;
        left: 0;
    }

    /* Dark Mode Styles for News Carousel UNO */
    [data-theme="dark"] .news-carousel { background-color: var(--color-bg); }
    [data-theme="dark"] .news-carousel__title { color: var(--color-text); }
    [data-theme="dark"] .news-card {
        background: var(--color-bg-light); border-color: var(--color-border);
    }
    [data-theme="dark"] .news-card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 10px 15px rgba(0,0,0,0.2);
        border-color: rgba(0, 102, 204, 0.3);
    }
    [data-theme="dark"] .news-card__title { color: var(--color-text); }
    [data-theme="dark"] .news-card__text { color: var(--color-text-light); }
    [data-theme="dark"] .news-card__date { background: rgba(26, 26, 26, 0.98); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
    [data-theme="dark"] .news-card__date .day { color: var(--color-text); }
    [data-theme="dark"] .news-card__link { color: #5dade2; }
    [data-theme="dark"] .news-card__link:hover { color: #3498db; }
    [data-theme="dark"] .news-carousel__dot { background: var(--color-border); }
    [data-theme="dark"] .news-carousel__dot--active { background: #0066CC; }
    [data-theme="dark"] .news-card__img-placeholder { background: #2D3748; }
</style>

@if($news && $news->count() > 0)
<section class="news-carousel">
    <div class="news-carousel__container">
        <div class="news-carousel__header">
            <h2 class="news-carousel__title">Actualités & Infos</h2>
            <div class="news-carousel__line"></div>
        </div>

        <div class="news-carousel__wrapper">
            <div class="news-carousel__track-container">
                <div class="news-carousel__track" id="newsTrack">
                    @foreach($news as $item)
                    <div class="news-carousel__item">
                        <article class="news-card">
                            <div class="news-card__image-container">
                                @if($item->image)
                                <img src="/storage/{{ $item->image }}" alt="{{ $item->title }}" class="news-card__image">
                            @else
                                    <div class="news-card__img-placeholder">
                                        <span class="header__logo-text">TAXI<span class="header__logo-accent" style="color:#0066CC;">UNO</span></span>
                                    </div>
                                @endif
                                <div class="news-card__date">
                                    <span class="day">{{ $item->created_at->format('d') }}</span>
                                    <span class="month">{{ $item->created_at->translatedFormat('M') }}</span>
                                </div>
                            </div>
                            <div class="news-card__content">
                                <h3 class="news-card__title">{{ $item->title }}</h3>
                                <p class="news-card__text">{{ Str::limit($item->content, 100) }}</p>
                                <a href="{{ route('news.show', $item->id) }}" class="news-card__link">Lire la suite 
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="news-carousel__footer">
            <div class="news-carousel__dots" id="newsDots"></div>
            <div class="news-carousel__nav">
                <button class="nav-btn prev" onclick="newsCarousel.prev()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button class="nav-btn next" onclick="newsCarousel.next()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<script>
const newsCarousel = {
    track: document.getElementById('newsTrack'),
    dotsContainer: document.getElementById('newsDots'),
    currentIndex: 0,
    totalItems: {{ $news->count() }},
    
    getInverseItemsPerView() {
        if (window.innerWidth >= 1024) return 3;
        if (window.innerWidth >= 768) return 2;
        return 1;
    },

    init() {
        this.render();
        window.addEventListener('resize', () => this.render());
        this.startAutoPlay();
    },

    render() {
        this.createDots();
        this.update();
    },

    createDots() {
        this.dotsContainer.innerHTML = '';
        const itemsPerView = this.getInverseItemsPerView();
        const numDots = Math.ceil(this.totalItems / itemsPerView);
        
        for (let i = 0; i < numDots; i++) {
            const dot = document.createElement('div');
            dot.className = `news-carousel__dot ${i === this.currentIndex ? 'news-carousel__dot--active' : ''}`;
            dot.onclick = () => this.goTo(i);
            this.dotsContainer.appendChild(dot);
        }
    },

    update() {
        const itemsPerView = this.getInverseItemsPerView();
        const maxIndex = Math.ceil(this.totalItems / itemsPerView) - 1;
        
        if (this.currentIndex > maxIndex) this.currentIndex = maxIndex;

        const offset = -(this.currentIndex * 100);
        this.track.style.transform = `translateX(${offset}%)`;

        const dots = this.dotsContainer.querySelectorAll('.news-carousel__dot');
        dots.forEach((dot, i) => {
            dot.classList.toggle('news-carousel__dot--active', i === this.currentIndex);
        });
    },

    next() {
        const itemsPerView = this.getInverseItemsPerView();
        const maxIndex = Math.ceil(this.totalItems / itemsPerView) - 1;
        this.currentIndex = this.currentIndex >= maxIndex ? 0 : this.currentIndex + 1;
        this.update();
    },

    prev() {
        const itemsPerView = this.getInverseItemsPerView();
        const maxIndex = Math.ceil(this.totalItems / itemsPerView) - 1;
        this.currentIndex = this.currentIndex <= 0 ? maxIndex : this.currentIndex - 1;
        this.update();
    },

    goTo(index) {
        this.currentIndex = index;
        this.update();
    },

    startAutoPlay() {
        setInterval(() => this.next(), 6000);
    }
};

document.addEventListener('DOMContentLoaded', () => newsCarousel.init());
</script>
@endif