<?php
/**
 * Template Name: Portfolio Page
 * ポートフォリオページのテンプレート
 */
get_header(); ?>

<main id="primary" class="site-main">
    <!-- ページヘッダー -->
    <section class="page-hero">
        <div class="container">
            <h1 class="page-title fade-in">Portfolio</h1>
            <p class="page-subtitle fade-in">これまでの制作実績をご紹介</p>
        </div>
    </section>

    <!-- フィルター -->
    <section class="portfolio-filter">
        <div class="container">
            <div class="filter-tabs">
                <button class="category-tab active" data-category="all">すべて</button>
                <?php
                $categories = get_terms(array(
                    'taxonomy' => 'portfolio_category',
                    'hide_empty' => false,
                ));
                
                if (!empty($categories) && !is_wp_error($categories)) {
                    foreach ($categories as $category) {
                        echo '<button class="category-tab" data-category="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</button>';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- ポートフォリオ一覧 -->
    <section class="portfolio-showcase">
        <div class="container">
            <div class="portfolio-grid">
                <?php
                $portfolio_args = array(
                    'post_type' => 'portfolio',
                    'posts_per_page' => -1,
                    'orderby' => 'date',
                    'order' => 'DESC'
                );
                $portfolio_query = new WP_Query($portfolio_args);

                if ($portfolio_query->have_posts()) :
                    while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
                        $media_type = get_post_meta(get_the_ID(), '_portfolio_media_type', true);
                        $video_url = get_post_meta(get_the_ID(), '_portfolio_video_url', true);
                        $categories = get_the_terms(get_the_ID(), 'portfolio_category');
                        $tags = get_the_terms(get_the_ID(), 'portfolio_tag');
                        $gallery_images = diyone_get_portfolio_gallery_images(get_the_ID());
                        
                        // カテゴリースラッグを取得
                        $category_slug = 'all';
                        if ($categories && !is_wp_error($categories)) {
                            $category_slug = $categories[0]->slug;
                        }
                        
                        // サムネイル画像の取得
                        if ($media_type === 'video' && !empty($video_url)) {
                            $thumbnail = diyone_get_video_thumbnail($video_url);
                            $thumbnail_html = $thumbnail ? '<img src="' . esc_url($thumbnail) . '" alt="' . esc_attr(get_the_title()) . '">' : '<div class="play-button">▶</div>';
                        } else {
                            $thumbnail_html = get_the_post_thumbnail(get_the_ID(), 'large');
                            if (empty($thumbnail_html)) {
                                $thumbnail_html = '<div class="no-image">No Image</div>';
                            }
                        }
                        
                        // カテゴリーからクラス名を生成
                        $category_class = 'default-thumb';
                        if ($categories && !is_wp_error($categories)) {
                            $cat_slug = $categories[0]->slug;
                            $category_class = $cat_slug . '-thumb';
                        }
                        
                        // ギャラリー画像のデータを準備
                        $gallery_data = '';
                        if (!empty($gallery_images)) {
                            $gallery_data = 'data-gallery=\'' . esc_attr(json_encode($gallery_images)) . '\'';
                        }
                ?>
                <div class="portfolio-item fade-in" 
                     data-category="<?php echo esc_attr($category_slug); ?>"
                     data-portfolio-id="<?php echo get_the_ID(); ?>" 
                     data-media-type="<?php echo esc_attr($media_type); ?>" 
                     data-video-url="<?php echo esc_attr($video_url); ?>"
                     <?php echo $gallery_data; ?>>
                    <div class="portfolio-image <?php echo esc_attr($category_class); ?>">
                        <?php echo $thumbnail_html; ?>
                        <?php if ($media_type === 'video') : ?>
                            <div class="play-button-overlay">▶</div>
                        <?php elseif (count($gallery_images) > 1) : ?>
                            <div class="gallery-badge">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <?php echo count($gallery_images); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="portfolio-content">
                        <h4><?php the_title(); ?></h4>
                        <p><?php echo wp_strip_all_tags(get_the_content()); ?></p>
                        <div class="portfolio-tags">
                            <?php if ($tags && !is_wp_error($tags)) : ?>
                                <?php foreach ($tags as $tag) : ?>
                                    <span class="portfolio-tag"><?php echo esc_html($tag->name); ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <p style="grid-column: 1/-1; text-align: center; color: #666;">
                        ポートフォリオがまだ登録されていません。
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 制作プロセス -->
    <section class="creation-process section">
        <div class="container">
            <h2 class="section-title fade-in">Creation Process</h2>
            <p class="section-subtitle fade-in">私たちの制作プロセス</p>
            
            <div class="process-grid">
                <div class="process-item fade-in">
                    <div class="process-step">1</div>
                    <div class="process-icon">💬</div>
                    <h4>ヒアリング</h4>
                    <p>お客様のご要望や目標を詳しくお伺いし、最適なプランをご提案</p>
                    <div class="process-arrow">→</div>
                </div>
                
                <div class="process-item fade-in">
                    <div class="process-step">2</div>
                    <div class="process-icon">✏️</div>
                    <h4>企画・設計</h4>
                    <p>戦略的な企画書を作成し、デザインやコンセプトを固めます</p>
                    <div class="process-arrow">→</div>
                </div>
                
                <div class="process-item fade-in">
                    <div class="process-step">3</div>
                    <div class="process-icon">🎨</div>
                    <h4>制作・開発</h4>
                    <p>プロのクリエイターチームが高品質なコンテンツを制作</p>
                    <div class="process-arrow">→</div>
                </div>
                
                <div class="process-item fade-in">
                    <div class="process-step">4</div>
                    <div class="process-icon">🚀</div>
                    <h4>納品・サポート</h4>
                    <p>完成したコンテンツを納品し、継続的にサポートいたします</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 成果・実績 -->
    <section class="results section">
        <div class="container">
            <h2 class="section-title fade-in">Our Results</h2>
            <p class="section-subtitle fade-in">数字で見る実績</p>
            
            <div class="results-grid">
                <div class="result-item fade-in">
                    <div class="result-number">100+</div>
                    <div class="result-label">プロジェクト</div>
                    <p>これまでに100件以上のプロジェクトを成功に導きました</p>
                </div>
                
                <div class="result-item fade-in">
                    <div class="result-number">95%</div>
                    <div class="result-label">顧客満足度</div>
                    <p>お客様から高い評価をいただいています</p>
                </div>
                
                <div class="result-item fade-in">
                    <div class="result-number">50+</div>
                    <div class="result-label">取引企業</div>
                    <p>様々な業界のクライアント様とお取引しています</p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- ポートフォリオモーダル -->
<div id="portfolio-modal" class="portfolio-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <button class="modal-close" aria-label="閉じる">&times;</button>
        <div class="modal-body">
            <div class="modal-media">
                <!-- スライドショーコンテナ -->
                <div class="slideshow-container"></div>
                <!-- スライドショーコントロール -->
                <div class="slideshow-controls" style="display: none;">
                    <button class="slide-prev" aria-label="前の画像">‹</button>
                    <button class="slide-next" aria-label="次の画像">›</button>
                </div>
                <!-- サムネイル一覧 -->
                <div class="slideshow-thumbnails" style="display: none;"></div>
            </div>
            <div class="modal-info">
                <h3 class="modal-title"></h3>
                <div class="modal-description"></div>
                <div class="modal-tags"></div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>