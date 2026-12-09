<?php
/**
 * Page: promise-dialogue.
 *
 * @package Ashika_Works
 */

get_header();
?>
<main id="main" class="page-main">
    <?php while (have_posts()) : the_post(); ?>
        <article class="entry">
            <header class="page-hero">
                <span class="accent-line" aria-hidden="true"></span>
                <h1><?php the_title(); ?></h1>
            </header>
            <div class="entry-content">
                <!-- wp:paragraph -->
                <p>見積もりの説明が横文字ばかりで、何を頼んでいるのか分からない。言われるまま契約して、あとから「思っていたものと違う」とならないか心配。Web制作の相談では、そうした不安を抱えたまま話し始める方が少なくありません。</p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"level":2} -->
                <h2 class="wp-block-heading">日常の言葉で、事業の想いを聞きます</h2>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>Ashika Worksのヒアリングは、専門用語を並べて進める場ではありません。「誰に、何を届けたいか」を、いつもの言葉でお聞かせください。難しい専門用語は使わず、普段の言葉でやりとりしながら進めます。</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph -->
                <p>強みも、料金の考え方も、まず事業の話として受け取ります。きれいな言葉に整えるのは、内容がそろってからです。</p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"level":2} -->
                <h2 class="wp-block-heading">構成と文章を、一緒に整理します</h2>
                <!-- /wp:heading -->

                <!-- wp:paragraph -->
                <p>伺った話は、ページの順番と文章に落としていきます。強みの見せ方、料金や流れの書き方、問い合わせまでの導線まで、完成前に一緒に読み合わせます。直したいところは、言葉をそろえながら何度でも整えます。</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph -->
                <p>「丸め込まれた」と感じないよう、決める前に、何を作るのかと、公開後にどこを自分たちで直すのかを言葉にして共有します。</p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"level":2} -->
                <h2 class="wp-block-heading">相談のときに、お話しいただくこと</h2>
                <!-- /wp:heading -->

                <!-- wp:list -->
                <ul class="wp-block-list"><li>事業を始めたきっかけと、これから届けたい人</li><li>今の案内で、伝わっていないと感じるところ</li><li>公開後に、自分たちで更新したいページ</li></ul>
                <!-- /wp:list -->
            </div>
            <div class="page-cta">
                <a class="button button-gold" href="<?php echo esc_url(ashika_line_url()); ?>" target="_blank" rel="noopener noreferrer">まずはLINEで無料相談する</a>
                <a class="page-back" href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
