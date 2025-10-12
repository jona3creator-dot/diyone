/**
 * Testimonial Slider JavaScript
 * お客様の声スライダー専用スクリプト
 */

document.addEventListener('DOMContentLoaded', function() {
    initTestimonialSlider();
});

/**
 * お客様の声スライダー初期化
 */
function initTestimonialSlider() {
    let currentSlide = 0;
    const testimonials = document.querySelectorAll('.testimonial-item');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = testimonials.length;

    // スライドがない場合は終了
    if (totalSlides === 0) {
        console.log('Testimonial items not found');
        return;
    }

    console.log('Testimonial slider initialized with ' + totalSlides + ' slides');

    /**
     * 指定されたスライドを表示
     */
    function showSlide(index) {
        // インデックスを範囲内に収める
        if (index < 0) {
            currentSlide = totalSlides - 1;
        } else if (index >= totalSlides) {
            currentSlide = 0;
        } else {
            currentSlide = index;
        }

        // すべてのスライドを非表示
        testimonials.forEach((testimonial, i) => {
            if (i === currentSlide) {
                testimonial.classList.add('active');
            } else {
                testimonial.classList.remove('active');
            }
        });
        
        // ドットの更新
        if (dots.length > 0) {
            dots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }
    }

    /**
     * 次のスライドへ
     */
    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    /**
     * 前のスライドへ
     */
    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    // ナビゲーションボタン
    const nextBtn = document.querySelector('.slider-btn.next');
    const prevBtn = document.querySelector('.slider-btn.prev');
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            nextSlide();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            prevSlide();
        });
    }

    // ドットナビゲーション
    if (dots.length > 0) {
        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                showSlide(index);
            });
        });
    }

    // キーボード操作（矢印キー）
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });

    // 自動スライド（5秒間隔）
    let autoSlideInterval = setInterval(nextSlide, 5000);

    // マウスオーバー時に自動スライドを停止
    const sliderContainer = document.querySelector('.testimonials-slider');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', function() {
            clearInterval(autoSlideInterval);
        });

        sliderContainer.addEventListener('mouseleave', function() {
            autoSlideInterval = setInterval(nextSlide, 5000);
        });
    }

    // 初期表示
    showSlide(0);
}