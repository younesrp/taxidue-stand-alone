@if($news && $news->count() > 0)
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    .news-section {
        background-color: #fcfcfd;
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
    }
    
    /* Background Decoration */
    .news-bg-pattern {
        position: absolute;
        top: -100px;
        right: -100px;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(220,20,60,0.04) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: 0;
        pointer-events: none;
    }
    .news-bg-pattern-2 {
        position: absolute;
        bottom: -50px;
        left: -150px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(45,55,72,0.03) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: 0;
        pointer-events: none;
    }

    .news-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        position: relative;
        z-index: 10;
    }

    .news-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 3.5rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .news-title-wrapper {
        position: relative;
    }

    .news-subtitle {
        color: #DC143C;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        display: block;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .news-subtitle::before {
        content: '';
        display: inline-block;
        width: 30px;
        height: 2px;
        background-color: #DC143C;
    }

    .news-title {
        font-size: 2.75rem;
        font-weight: 900;
        color: #1a202c;
        line-height: 1.2;
        margin: 0;
        letter-spacing: -0.5px;
    }

    .news-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03), 0 1px 3px rgba(0,0,0,0.02);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        border: 1px solid rgba(226, 232, 240, 0.6);
        text-decoration: none;
    }
    
    .news-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(220, 20, 60, 0.1), 0 10px 15px rgba(0,0,0,0.05);
        border-color: rgba(220, 20, 60, 0.15);
    }

    .news-card-img-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .news-card-img-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0) 40%, rgba(0,0,0,0.7) 100%);
        z-index: 1;
        opacity: 0.8;
        transition: opacity 0.4s ease;
    }

    .news-card:hover .news-card-img-overlay {
        opacity: 1;
    }

    .news-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .news-card:hover .news-card-img {
        transform: scale(1.06);
    }

    .news-card-date {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(8px);
        padding: 10px 12px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        min-width: 65px;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .news-card:hover .news-card-date {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 10px 25px rgba(220,20,60,0.15);
    }

    .news-card-date .day { 
        font-size: 1.4rem; 
        font-weight: 800;
        display: block; 
        line-height: 1;
        color: #1a202c; 
        letter-spacing: -0.5px;
    }
    
    .news-card-date .month { 
        font-size: 0.75rem; 
        font-weight: 700;
        text-transform: uppercase; 
        color: #DC143C;
        margin-top: 5px;
        display: block;
        letter-spacing: 1px;
    }
    
    .news-card-body {
        padding: 2rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: #fff;
        position: relative;
        z-index: 2;
    }

    .news-card-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: #2d3748;
        margin-bottom: 1rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.3s ease;
    }

    .news-card:hover .news-card-title {
        color: #DC143C;
    }

    .news-card-excerpt {
        color: #718096;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 2rem;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .news-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 1.25rem;
        border-top: 1px solid #edf2f7;
    }

    .news-card-btn {
        display: inline-flex;
        align-items: center;
        color: #1a202c;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .news-card-btn-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: #f7fafc;
        border-radius: 50%;
        margin-left: 12px;
        transition: all 0.3s ease;
        color: #a0aec0;
    }

    .news-card:hover .news-card-btn {
        color: #DC143C;
    }

    .news-card:hover .news-card-btn-icon {
        background: #DC143C;
        color: white;
        transform: translateX(5px);
        box-shadow: 0 4px 10px rgba(220,20,60,0.2);
    }

    /* Swiper Styling */
    .swiper-slide {
        height: auto;
        padding: 1rem 0.5rem 3rem; /* Padding for shadow */
    }

    .news-navigation {
        display: flex;
        gap: 12px;
    }

    .news-nav-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4a5568;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    .news-nav-btn:hover {
        background: #DC143C;
        color: white;
        border-color: #DC143C;
        transform: scale(1.05);
        box-shadow: 0 8px 15px rgba(220,20,60,0.2);
    }
    
    .news-nav-btn.swiper-button-disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: #f7fafc;
        color: #cbd5e0;
        border-color: #edf2f7;
        box-shadow: none;
    }
    .news-nav-btn.swiper-button-disabled:hover {
        transform: none;
    }

    .swiper-pagination {
        position: relative !important;
        margin-top: 0.5rem;
    }

    .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #cbd5e0;
        opacity: 1;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        margin: 0 6px !important;
    }

    .swiper-pagination-bullet-active {
        background: #DC143C;
        width: 28px;
        border-radius: 4px;
    }

    @media (max-width: 768px) {
        .news-title { font-size: 2.2rem; }
        .news-header { flex-direction: column; align-items: flex-start; }
        .news-navigation { display: none; } /* Hide arrows on mobile, rely on swipe and dots */
        .news-section { padding: 4rem 0; }
    }

    /* Fallback Image Placeholder */
    .news-card-placeholder {
        background: #e2e8f0;
    }
    .news-card-placeholder span {
        color: #cbd5e0;
    }

    /* Dark Mode Styles for News Carousel */
    [data-theme="dark"] .news-section {
        background-color: var(--color-bg);
    }
    [data-theme="dark"] .news-bg-pattern {
        background: radial-gradient(circle, rgba(220,20,60,0.08) 0%, rgba(10,10,10,0) 70%);
    }
    [data-theme="dark"] .news-bg-pattern-2 {
        background: radial-gradient(circle, rgba(96,165,250,0.05) 0%, rgba(10,10,10,0) 70%);
    }
    [data-theme="dark"] .news-title {
        color: var(--color-text);
    }
    [data-theme="dark"] .news-card,
    [data-theme="dark"] .news-card-body {
        background: var(--color-bg-light);
        border-color: var(--color-border);
    }
    [data-theme="dark"] .news-card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 10px 15px rgba(0,0,0,0.2);
        border-color: rgba(220, 20, 60, 0.3);
    }
    [data-theme="dark"] .news-card-date {
        background: rgba(26, 26, 26, 0.98);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    [data-theme="dark"] .news-card-date .day {
        color: var(--color-text);
    }
    [data-theme="dark"] .news-card-title {
        color: var(--color-text);
    }
    [data-theme="dark"] .news-card:hover .news-card-title {
        color: var(--color-secondary);
    }
    [data-theme="dark"] .news-card-excerpt {
        color: var(--color-text-light);
    }
    [data-theme="dark"] .news-card-footer {
        border-top-color: var(--color-border);
    }
    [data-theme="dark"] .news-card-btn {
        color: var(--color-text);
    }
    [data-theme="dark"] .news-card:hover .news-card-btn {
        color: var(--color-secondary);
    }
    [data-theme="dark"] .news-card-btn-icon {
        background: var(--color-bg);
        color: var(--color-text-light);
    }
    [data-theme="dark"] .news-card:hover .news-card-btn-icon {
        background: var(--color-secondary);
        color: white;
        box-shadow: 0 4px 10px rgba(220,20,60,0.4);
    }
    [data-theme="dark"] .news-nav-btn {
        background: var(--color-bg-light);
        border-color: var(--color-border);
        color: var(--color-text-light);
    }
    [data-theme="dark"] .news-nav-btn:hover {
        background: var(--color-secondary);
        color: white;
        border-color: var(--color-secondary);
        box-shadow: 0 8px 15px rgba(220,20,60,0.3);
    }
    [data-theme="dark"] .news-nav-btn.swiper-button-disabled {
        background: var(--color-bg);
        color: var(--color-border);
        border-color: var(--color-border);
    }
    [data-theme="dark"] .swiper-pagination-bullet {
        background: var(--color-border);
    }
    [data-theme="dark"] .swiper-pagination-bullet-active {
        background: var(--color-secondary);
    }
    [data-theme="dark"] .news-card-placeholder {
        background: #2D3748;
    }
    [data-theme="dark"] .news-card-placeholder span {
        color: #4A5568;
    }
</style>

<section class="news-section" id="actualites">
    <div class="news-bg-pattern"></div>
    <div class="news-bg-pattern-2"></div>
    
    <div class="news-container">
        <div class="news-header">
            <div class="news-title-wrapper">
                <span class="news-subtitle">Notre blog</span>
                <h2 class="news-title">Dernières Actualités</h2>
            </div>
            
            <div class="news-navigation">
                <div class="news-nav-btn swiper-button-prev-custom">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                </div>
                <div class="news-nav-btn swiper-button-next-custom">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </div>
            </div>
        </div>

        <div class="swiper newsSwiper">
            <div class="swiper-wrapper">
                @foreach($news as $item)
                <div class="swiper-slide">
                    <a href="{{ route('news.show', $item->id) }}" class="news-card">
                        <div class="news-card-img-wrapper">
                            <div class="news-card-img-overlay"></div>
                            @if($item->image)
                                <img src="{{ url('/img.php/' . $item->image) }}" alt="{{ $item->title }}" class="news-card-img" loading="lazy">
                            @else
                                <div class="news-card-placeholder" style="width: 100%; height: 100%; display:flex; align-items:center; justify-content:center; position:absolute; top:0; left:0;">
                                    <span style="font-weight:900; font-size: 1.5rem; letter-spacing: 2px;">TAXI DUE</span>
                                </div>
                            @endif
                            <div class="news-card-date">
                                <span class="day">{{ $item->created_at->format('d') }}</span>
                                <span class="month">{{ $item->created_at->translatedFormat('M') }}</span>
                            </div>
                        </div>
                        <div class="news-card-body">
                            <h3 class="news-card-title">{{ $item->title }}</h3>
                            <p class="news-card-excerpt">{{ Str::limit($item->content, 110) }}</p>
                            <div class="news-card-footer">
                                <span class="news-card-btn">
                                    Lire l'article
                                    <div class="news-card-btn-icon">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </div>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            
            <!-- Replace default pagination -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiper = new Swiper(".newsSwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: false, /* Set to false for better UX when there are few items */
            autoplay: {
                delay: 6000,
                disableOnInteraction: true,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next-custom",
                prevEl: ".swiper-button-prev-custom",
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 24,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1100: {
                    slidesPerView: 3,
                    spaceBetween: 40,
                },
            },
        });
    });
</script>
@endif