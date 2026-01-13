<?php
/**
 * Footer.
 */
?>

<!-- BEGIN of footer -->
<footer class="footer">
    <div class="grid-container grid-container--s">
        <div class="grid-x grid-margin-x footer__container">
            <div class="cell large-3">
                <div class="footer__logo">
                    <?php if ($footer_logo = get_field(
                        'footer_logo', 'options'
                    )
                    ) {
                        echo wp_get_attachment_image(
                            $footer_logo['id'], 'medium'
                        );
                    } else {
                        show_custom_logo();
                    } ?>
                </div>
            </div>
            <div class="cell large-6 footer__menus">
                <?php
                $footer_menus = get_field('footer_menu', 'option');
                if (!empty($footer_menus)) :
                    foreach ($footer_menus as $footer_menu):
                        $menu_links = $footer_menu['footer_menu_links'] ?? [];
                        if (!empty($menu_links)):
                            $menu_title = $footer_menu['footer_menu_title'] ??
                                '';
                            ?>
                            <div class="footer__menu">
                                <?php if ($menu_title): ?>
                                    <div class="footer__title">
                                        <h3 class="title"><?= esc_html($menu_title); ?></h3>
                                    </div>
                                <?php endif; ?>
                                <div class="footer__menu-links">
                                    <?php foreach ($menu_links as $links):
                                        $link = $links['link'] ?? [];
                                        if (!empty($link)):
                                            $url = $link['url'] ?? '';
                                            $title = $link['title'] ?? '';
                                            $target = $link['target'] ??
                                                '_self';
                                            if ($url && $title): ?>
                                                <a href="<?= esc_url($url); ?>"
                                                   aria-label="<?= esc_attr(
                                                       $title
                                                   ); ?>" target="<?= esc_attr(
                                                    $target
                                                ); ?>">
                                                    <?= esc_html($title); ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif;
                    endforeach;
                endif;
                ?>

            </div>
            <div class="cell large-3 footer__sp">
                <?php $socials_text = get_field('social_media_title', 'option');
                if ($socials_text) :?>
                    <h3 class="footer__title title"><?= esc_html(
                            $socials_text
                        ) ?></h3>
                <?php endif; ?>
                <?php get_template_part('parts/socials'); ?>
                <?php if ($copyright = get_field('copyright', 'options')) { ?>
                    <div class="footer__copy"><?php echo $copyright; ?></div>
                <?php } ?>
            </div>
        </div>
    </div>
</footer>
<!-- END of footer -->

<?php wp_footer(); ?>
</body>
</html>
