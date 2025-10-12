// DIYONE WordPress Theme JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    console.log('Script loaded'); // デバッグ用
    
    // スムーススクロール
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // サービスカードの開閉（アコーディオン）
    const serviceCards = document.querySelectorAll('.service-card');
    console.log('Service cards found:', serviceCards.length); // デバッグ用
    
    serviceCards.forEach((card, index) => {
        card.addEventListener('click', function(e) {
            // クリックされた要素がリンクでないことを確認
            if (e.target.tagName === 'A') {
                return;
            }
            
            console.log('Card clicked:', index); // デバッグ用
            
            const isOpen = this.classList.contains('open');
            console.log('Card is open:', isOpen); // デバッグ用
            
            // 他のすべてのカードから open クラスを削除
            serviceCards.forEach(otherCard => {
                if (otherCard !== this) {
                    otherCard.classList.remove('open');
                }
            });
            
            // クリックしたカードが閉じていた場合のみ開く
            if (!isOpen) {
                this.classList.add('open');
            } else {
                this.classList.remove('open');
            }
        });
    });
    
    // お問い合わせフォームの送信処理
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('.form-submit');
            
            if (submitButton) {
                // ボタンを無効化
                submitButton.disabled = true;
                
                // テキストを変更
                submitButton.textContent = '送信中...';
                
                // スタイルを変更
                submitButton.style.opacity = '0.7';
                submitButton.style.cursor = 'wait';
            }
        });
    }
    
    // フェードインアニメーション
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });

    // ヘッダーの背景色変更と上に戻るボタン
    const header = document.querySelector('.site-header');
    const backToTop = document.getElementById('back-to-top');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            if (header) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            }
        } else {
            if (header) {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = 'none';
            }
        }
        if (backToTop) {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }
    });

    // 上に戻るボタン
    if (backToTop) {
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // モバイルメニュー
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileOverlay = document.querySelector('.mobile-menu-overlay');
    const mobileClose = document.querySelector('.mobile-menu-close');
    
    // 🔥 ここに追加が必要！
    if (mobileOverlay) {
        mobileOverlay.style.display = 'none';
        mobileOverlay.classList.remove('active');
    }


    if (mobileToggle && mobileOverlay) {
        mobileToggle.addEventListener('click', function() {
            mobileOverlay.style.display = 'block';
            requestAnimationFrame(function() {
                mobileOverlay.classList.add('active');
            });
            document.body.style.overflow = 'hidden';
        });

        function closeMobileMenu() {
            if (mobileOverlay) {
                mobileOverlay.classList.remove('active');
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        if (!mobileOverlay.classList.contains('active')) {
                            mobileOverlay.style.display = 'none';
                        }
                    });
                });
                document.body.style.overflow = 'auto';
            }
        }

        if (mobileClose) {
            mobileClose.addEventListener('click', closeMobileMenu);
        }

        mobileOverlay.addEventListener('click', function(e) {
            if (e.target === mobileOverlay) {
                closeMobileMenu();
            }
        });

        document.querySelectorAll('.mobile-nav-menu a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    // レスポンシブ対応
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            if (mobileOverlay) {
                mobileOverlay.classList.remove('active');
                mobileOverlay.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }
    });

    // ページロード完了時の初期化
    window.addEventListener('load', function() {
        document.querySelectorAll('.fade-in').forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight) {
                el.classList.add('visible');
            }
        });
    });
});