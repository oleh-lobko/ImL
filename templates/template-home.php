<?php
/**
 * Template Name: Home Page.
 */
get_header(); ?>

<!--HOME PAGE SLIDER-->
<?php if (shortcode_exists('slider')) {
    echo do_shortcode('[slider]');
} ?>
<!--END of HOME PAGE SLIDER-->

<?php $tabs = get_field('tabs') ?? [];
if (!empty($tabs)):
    $tabs_link_text = get_field('tabs_link_text') ?? ''; ?>
    <section class="h-tabs">
        <div class="grid-container">
            <div class="h-tabs__content">
                <ul class="tabs show-for-large" data-tabs id="h-tabs">
                    <?php foreach ($tabs as $index => $tab): ?>
                        <li class="tabs-title <?= $index === 0 ? 'is-active'
                            : '' ?>"><a
                                href="#panel<?= esc_attr($index) ?>v"
                                aria-selected="true"><?= esc_html(
                                    $tab['tab_title']
                                ) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="h-tabs__select-box">
                    <select name="" id="h-tabs-select"
                            class="hide-for-large h-tabs__select">
                        <?php foreach ($tabs as $index => $tab): ?>
                            <option
                                value="#panel<?= esc_attr(
                                    $index
                                ) ?>v"><?= esc_html(
                                    $tab['tab_title']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tabs-content " data-tabs-content="h-tabs">
                    <?php foreach ($tabs as $index => $tab):
                        $main = $tab['tab_main_content'] ?? '';
                        $sub = $tab['tab_sub_content'] ?? '';
                        ?>
                        <div class="tabs-panel <?= $index === 0 ? 'is-active'
                            : '' ?>"
                             id="panel<?= esc_attr($index) ?>v">
                            <?php if ($main) : ?>
                                <div class="tabs-panel__main">
                                    <?php if ($main) : ?>
                                        <div class="tabs-panel__box">
                                            <div class="tabs-panel__content">
                                                <?= $main ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($tabs_link_text) :
                                        $category = get_category_by_slug(
                                            'uncategorized'
                                        );
                                        $category_link = get_category_link(
                                            $category->term_id
                                        );
                                        if ($category_link) :?>
                                            <div class="tabs-panel__link link">
                                                <a aria-label="<?= esc_attr(
                                                    $tabs_link_text
                                                ); ?>"
                                                   href="<?= $category_link ?>">
                                                    <?= esc_html(
                                                        $tabs_link_text
                                                    ); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($sub) : ?>
                                <div class="tabs-panel__sub">
                                    <div class="tabs-panel__content">
                                        <?= $sub ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>


<?php $side_tabs = get_field('side_tabs') ?? [];
if (!empty($side_tabs)): ?>
    <section class="side_tabs">
        <div class="grid-container grid-container--s">
            <div class="grid-x align-justify">
                <div class="cell large-3">
                    <ul class="tabs"
                        data-responsive-accordion-tabs="accordion large-tabs"
                        id="v-tabs">
                        <?php foreach ($side_tabs as $index => $tab):
                            $side_tab_title = $tab['side_tab_title'] ?? ''; ?>
                            <li class="tabs-title <?= $index == 0 ? 'is-active'
                                : '' ?>"><a
                                    href="#v-panel<?= esc_attr($index) ?>"
                                    aria-selected="true"><?= esc_html(
                                        $side_tab_title
                                    ) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="cell large-8">
                    <div class="tabs-content" data-tabs-content="v-tabs">
                        <?php foreach ($side_tabs as $index => $tab):
                            $side_tab_image = $tab['side_tab_image'] ?? '';
                            $side_tab_content = $tab['side_tab_content'] ??
                                ''; ?>
                            <div class="tabs-panel <?= $index == 0 ? 'is-active'
                                : '' ?>" id="v-panel<?= esc_attr($index) ?>">
                                <?= wp_get_attachment_image(
                                    $tab['side_tab_image'], 'full'
                                ); ?>
                                <?php if ($side_tab_content) : ?>
                                    <div class="tabs-panel__content">
                                        <?= $side_tab_content ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $faqs = get_field('faqs', 'option') ?? [];
if (!empty($faqs)):
    $faqs_section_title = get_field('faqs_section_title', 'option'); ?>
    <section class="faqs">
        <div class="grid-container grid-container--s">
            <div class="faqs__title">
                <h2 class="title"><?= esc_html($faqs_section_title) ?></h2>
            </div>
            <ul class="accordion" data-accordion>
                <?php foreach ($faqs as $index => $faq):
                    $faq_title = $faq['faq_title'] ?? '';
                    $faq_content = $faq['faq_content'] ?? ''; ?>
                    <li class="accordion-item <?= $index === 0 ? 'is-active'
                        : '' ?>" data-accordion-item>
                        <a href="#"
                           class="accordion-title a-title"><?= esc_html(
                                $faq_title
                            ) ?></a>
                        <div class="accordion-content" data-tab-content>
                            <p><?= $faq_content ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>



<?php $video_url = get_field('video_url') ?? '';
if (!empty($video_url)):
    $video_image = get_field('video_image') ?? ''; ?>
    <section class="video">
        <div class="grid-container grid-container--s">
            <a class="video__item" href="<?= esc_url($video_url); ?>"
               data-fancybox data-width="1440"
               data-height="846">
                <div class="video__wrapper">
                    <img class="video__image"
                         src="<?= esc_url($video_image); ?>" alt="Video poster"
                         width="1440"
                         height="761"/>
                </div>
            </a>
        </div>
    </section>
<?php endif; ?>



<?php $testimonials = get_field('testimonials_select') ?? [];
if (!empty($testimonials)):
    $testimonials_button_text = get_field('testimonials_button_text') ?? ''; ?>
    <section class="testimonials">
        <div class="grid-container grid-container--s">
            <div class="testimonials__slider">
                <?php foreach ($testimonials as $post):
                    setup_postdata($post);
                    $title = get_the_title() ?? '';
                    $content = get_the_content() ?? ''; ?>
                    <div class="testimonial">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="testimonial__image">
                                <?php the_post_thumbnail(); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($title) : ?>
                            <h2 class="testimonial__title title"><?= esc_html(
                                    $title
                                ) ?></h2>
                        <?php endif; ?>
                        <?php if ($content) : ?>
                            <p class="testimonial__content"><?= $content ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <?php if ($testimonials_button_text) : ?>


                <div class="testimonials__link">
                    <a href="<?= get_post_type_archive_link('testimonialss') ?>"
                       aria-label="<?= esc_attr(
                           $testimonials_button_text
                       ) ?>"><?= esc_html($testimonials_button_text) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>


<?php $features = get_terms([
    'taxonomy' => 'feature',
    'hide_empty' => true,
]);
$count = count($features);
$plans = get_field('plans_select') ?? [];
$plans_button_text = get_field('plans_button_text') ?? [];


if (!empty($features) && !empty($plans)) : ?>
    <section class="plans">
        <div class="grid-container grid-container--s">
            <div class="plans__table"
                 style="grid-template-rows: 60px repeat(<?= esc_attr(
                     $count + 1
                 ) ?>, 53px); grid-template-columns: 1.23fr repeat(<?= esc_attr(
                     count($plans)
                 ) ?>, 1fr);">
                <div class="plans__col show-for-large">
                    <div class="plans__cell plans__cell--label"></div>
                    <?php foreach ($features as $feature): ?>
                        <div class="plans__cell">
                            <?php if ($feature->name) : ?>
                                <?= esc_html($feature->name) ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="plans__cell plans__cell--bottom"></div>
                </div>
                <?php foreach ($plans as $post):
                    setup_postdata($post);
                    $terms = get_the_terms(get_the_ID(), 'feature') ?? [];
                    $color = get_field('plan_background_color', $post->ID) ??
                        'transparent'; ?>
                    <div class="plans__col">
                        <div class="plans__cell plans__cell--label"
                             style="background-color: <?= esc_attr($color); ?>">
                            <?php if (get_the_title()) : ?>
                                <?= the_title() ?>
                            <?php endif; ?>
                        </div>

                        <?php if ($terms) : ?>
                            <?php for ($i = 0; $i < $count; $i++) :
                                $ticked = false; ?>
                                <?php for ($j = 0; $j < count($terms); $j++) {
                                if ($features[$i]->slug === $terms[$j]->slug) {
                                    $ticked = true;
                                    break;
                                }
                            } ?>

                                <div class="plans__cell <?= $ticked
                                    ? 'plans__cell--ticked'
                                    : 'plans__cell--none' ?>"
                                     data-feature="<?= esc_attr(
                                         $features[$i]->name
                                     ); ?>"
                                     style="background-color: <?= esc_attr(
                                         $color
                                     ); ?>">
                                </div>
                                <?php $ticked = false;
                            endfor; ?>
                        <?php endif; ?>

                        <div class="plans__cell plans__cell--bottom"
                             style="background-color: <?= esc_attr($color); ?>">
                            <a href="<?php the_permalink(); ?>">
                                <?= esc_html($plans_button_text); ?>
                            </a>
                        </div>
                    </div>

                <?php endforeach;
                wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>



<?php $films = get_field('films') ?? [];
if (!empty($films)):
    $table_labels = get_field('films_table_labels') ?? []; ?>
    <section class="films">
        <div class="grid-container grid-container--s">
            <div class="films__table"
                 style="grid-template-columns: repeat(<?= esc_attr(
                     count($table_labels)
                 ) ?>, auto);">
                <div class="films__row films__row--labels">
                    <?php foreach ($table_labels as $key => $label): ?>
                        <?php
                        $class = 'films__cell';
                        if ($key == "film_worldwide_gross"
                            || $key == "film_domestic_gross"
                            || $key == "film_budget"
                        ) {
                            $class = $class . ' films__cell--num-label';
                        } ?>
                        <div class="<?= $class ?>">
                            <?= esc_html($label) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php foreach ($films as $film): ?>
                    <div class="films__row">
                        <?php foreach ($film as $key => $film_item): ?>

                            <?php
                            if ($key == "film_worldwide_gross"
                                || $key == "film_domestic_gross"
                                || $key == "film_budget"
                            ): ?>
                                <div class="films__cell films__cell--num"
                                     data-label="<?= esc_attr(
                                         $table_labels[$key]
                                     ) ?>">
                                    <?= esc_html(formatCurrency($film_item)) ?>
                                </div>

                            <?php else: ?>
                                <div class="films__cell"
                                     data-label="<?= esc_attr(
                                         $table_labels[$key]
                                     ) ?>">
                                    <?= esc_html($film_item) ?>
                                </div>

                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>



<?php
$posts = get_field('blog_posts') ?? [];

if (!empty($posts)):
    $blog_title = get_field('blog_section_title');
    $blog_link = get_field('blog_link');
    ?>

    <section class="blog-section">
        <div class="grid-container grid-container--s">
            <div class="blog-section__title">
                <h2 class="title"><?php echo esc_html(
                        $blog_title
                    ); ?></h2>
            </div>
            <div class="grid-x grid-margin-x blog-section__grid">
                <?php foreach ($posts as $post):
                    setup_postdata($post);
                    $date = get_the_date('d.m');
                    $year = get_the_date('Y');
                    $permalink = get_permalink();
                    $content = get_the_content() ?? '';
                    $title = get_the_title() ?? ''; ?>
                    <div class="cell medium-6 post-card">
                        <a href="<?php echo esc_url($permalink); ?>">
                            <div class="post-card__date">
                                <p><?php echo esc_html($date); ?></p>
                                <p><?php echo esc_html($year); ?></p>
                            </div>
                            <h3 class="post-card__title"><?php echo esc_html(
                                    $title
                                ); ?></h3>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-card__img">
                                    <?php the_post_thumbnail(); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (trim($content)) : ?>
                                <p class="post-card__content">
                                    <?= wp_kses_post(
                                        wp_trim_words($content, 17)
                                    ) ?>
                                </p>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach;
                wp_reset_postdata(); ?>
            </div>

            <?php if ($blog_link) :
                $category = get_category_by_slug(
                    'uncategorized'
                );
                $category_link = get_category_link(
                    $category->term_id
                );
                if ($category_link) :?>
                    <div class="blog-section__link link">
                        <a href="<?= $category_link ?>"><?= esc_html(
                                $blog_link
                            ); ?></a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </section>
<?php endif; ?>


<?php $contact_form_item = get_field('contact_form_item') ?? '';
if (!empty($contact_form_item)):
    $contact_form_description = get_field('contact_form_description') ?? '';
    $contact_form_background = get_field('contact_form_background') ?? ''; ?>
    <section class="contact-form" <?= bg($contact_form_background) ?>>
        <div class="grid-container">
            <div class="contact-form__wrapper">
                <?php if ($contact_form_description): ?>
                    <div class="contact-form__description">
                        <?= $contact_form_description; ?>
                    </div>
                <?php endif; ?>

                <?php echo do_shortcode(
                    '[gravityform id="' . $contact_form_item
                    . '" title="false"]'
                ) ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<!-- END of main content -->

<?php get_footer(); ?>
