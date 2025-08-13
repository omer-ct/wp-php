<?php
/**
 * Advanced Custom Fields (ACF) Professional Templates
 * 
 * This file contains professional examples of ACF field configurations,
 * template usage, and best practices for WordPress development.
 * 
 * @package WordPress
 * @subpackage Professional-Theme
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ACF Field Group: Hero Section
 * Professional hero section with flexible content
 */
function acf_hero_section_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_hero_section',
            'title' => 'Hero Section',
            'fields' => array(
                array(
                    'key' => 'field_hero_layout',
                    'label' => 'Hero Layout',
                    'name' => 'hero_layout',
                    'type' => 'select',
                    'choices' => array(
                        'full_width' => 'Full Width',
                        'contained' => 'Contained',
                        'split' => 'Split Layout'
                    ),
                    'default_value' => 'full_width',
                    'return_format' => 'value',
                ),
                array(
                    'key' => 'field_hero_background',
                    'label' => 'Background',
                    'name' => 'hero_background',
                    'type' => 'group',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_hero_bg_type',
                            'label' => 'Background Type',
                            'name' => 'bg_type',
                            'type' => 'radio',
                            'choices' => array(
                                'image' => 'Image',
                                'video' => 'Video',
                                'color' => 'Solid Color',
                                'gradient' => 'Gradient'
                            ),
                            'default_value' => 'image',
                        ),
                        array(
                            'key' => 'field_hero_bg_image',
                            'label' => 'Background Image',
                            'name' => 'bg_image',
                            'type' => 'image',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_bg_type',
                                        'operator' => '==',
                                        'value' => 'image',
                                    ),
                                ),
                            ),
                            'return_format' => 'array',
                            'preview_size' => 'medium',
                            'library' => 'all',
                        ),
                        array(
                            'key' => 'field_hero_bg_video',
                            'label' => 'Background Video',
                            'name' => 'bg_video',
                            'type' => 'file',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_bg_type',
                                        'operator' => '==',
                                        'value' => 'video',
                                    ),
                                ),
                            ),
                            'return_format' => 'array',
                            'library' => 'all',
                            'mime_types' => 'mp4,webm,ogg',
                        ),
                        array(
                            'key' => 'field_hero_bg_color',
                            'label' => 'Background Color',
                            'name' => 'bg_color',
                            'type' => 'color_picker',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_bg_type',
                                        'operator' => '==',
                                        'value' => 'color',
                                    ),
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_hero_bg_gradient',
                            'label' => 'Gradient Colors',
                            'name' => 'bg_gradient',
                            'type' => 'group',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_bg_type',
                                        'operator' => '==',
                                        'value' => 'gradient',
                                    ),
                                ),
                            ),
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_hero_gradient_start',
                                    'label' => 'Start Color',
                                    'name' => 'start_color',
                                    'type' => 'color_picker',
                                ),
                                array(
                                    'key' => 'field_hero_gradient_end',
                                    'label' => 'End Color',
                                    'name' => 'end_color',
                                    'type' => 'color_picker',
                                ),
                                array(
                                    'key' => 'field_hero_gradient_direction',
                                    'label' => 'Direction',
                                    'name' => 'direction',
                                    'type' => 'select',
                                    'choices' => array(
                                        'to right' => 'Horizontal',
                                        'to bottom' => 'Vertical',
                                        '45deg' => 'Diagonal',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_hero_content',
                    'label' => 'Hero Content',
                    'name' => 'hero_content',
                    'type' => 'group',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_hero_title',
                            'label' => 'Title',
                            'name' => 'title',
                            'type' => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key' => 'field_hero_subtitle',
                            'label' => 'Subtitle',
                            'name' => 'subtitle',
                            'type' => 'textarea',
                            'rows' => 3,
                        ),
                        array(
                            'key' => 'field_hero_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'wysiwyg',
                            'tabs' => 'all',
                            'toolbar' => 'full',
                            'media_upload' => 0,
                        ),
                        array(
                            'key' => 'field_hero_buttons',
                            'label' => 'Call to Action Buttons',
                            'name' => 'buttons',
                            'type' => 'repeater',
                            'max' => 3,
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_hero_button_text',
                                    'label' => 'Button Text',
                                    'name' => 'text',
                                    'type' => 'text',
                                    'required' => 1,
                                ),
                                array(
                                    'key' => 'field_hero_button_url',
                                    'label' => 'Button URL',
                                    'name' => 'url',
                                    'type' => 'link',
                                    'required' => 1,
                                ),
                                array(
                                    'key' => 'field_hero_button_style',
                                    'label' => 'Button Style',
                                    'name' => 'style',
                                    'type' => 'select',
                                    'choices' => array(
                                        'primary' => 'Primary',
                                        'secondary' => 'Secondary',
                                        'outline' => 'Outline',
                                        'ghost' => 'Ghost',
                                    ),
                                    'default_value' => 'primary',
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_hero_overlay',
                    'label' => 'Overlay Settings',
                    'name' => 'hero_overlay',
                    'type' => 'group',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_hero_overlay_enable',
                            'label' => 'Enable Overlay',
                            'name' => 'enable',
                            'type' => 'true_false',
                            'ui' => 1,
                        ),
                        array(
                            'key' => 'field_hero_overlay_color',
                            'label' => 'Overlay Color',
                            'name' => 'color',
                            'type' => 'color_picker',
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_overlay_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                        array(
                            'key' => 'field_hero_overlay_opacity',
                            'label' => 'Overlay Opacity',
                            'name' => 'opacity',
                            'type' => 'range',
                            'min' => 0,
                            'max' => 100,
                            'step' => 5,
                            'default_value' => 50,
                            'conditional_logic' => array(
                                array(
                                    array(
                                        'field' => 'field_hero_overlay_enable',
                                        'operator' => '==',
                                        'value' => '1',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'page',
                    ),
                ),
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'page-home.php',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => 'Professional hero section configuration',
        ));
    }
}

/**
 * ACF Field Group: Team Member Profile
 * Complete team member profile with social links
 */
function acf_team_member_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_team_member',
            'title' => 'Team Member Profile',
            'fields' => array(
                array(
                    'key' => 'field_team_position',
                    'label' => 'Position/Title',
                    'name' => 'position',
                    'type' => 'text',
                    'required' => 1,
                ),
                array(
                    'key' => 'field_team_department',
                    'label' => 'Department',
                    'name' => 'department',
                    'type' => 'select',
                    'choices' => array(
                        'executive' => 'Executive',
                        'marketing' => 'Marketing',
                        'sales' => 'Sales',
                        'development' => 'Development',
                        'design' => 'Design',
                        'support' => 'Support',
                        'hr' => 'Human Resources',
                    ),
                    'return_format' => 'value',
                ),
                array(
                    'key' => 'field_team_bio',
                    'label' => 'Biography',
                    'name' => 'bio',
                    'type' => 'wysiwyg',
                    'tabs' => 'all',
                    'toolbar' => 'full',
                    'media_upload' => 1,
                ),
                array(
                    'key' => 'field_team_skills',
                    'label' => 'Skills & Expertise',
                    'name' => 'skills',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_skill_name',
                            'label' => 'Skill Name',
                            'name' => 'skill_name',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_team_skill_level',
                            'label' => 'Skill Level',
                            'name' => 'skill_level',
                            'type' => 'range',
                            'min' => 1,
                            'max' => 10,
                            'step' => 1,
                            'default_value' => 5,
                        ),
                    ),
                ),
                array(
                    'key' => 'field_team_contact',
                    'label' => 'Contact Information',
                    'name' => 'contact',
                    'type' => 'group',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_email',
                            'label' => 'Email',
                            'name' => 'email',
                            'type' => 'email',
                        ),
                        array(
                            'key' => 'field_team_phone',
                            'label' => 'Phone',
                            'name' => 'phone',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_team_linkedin',
                            'label' => 'LinkedIn',
                            'name' => 'linkedin',
                            'type' => 'url',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_team_social_media',
                    'label' => 'Social Media',
                    'name' => 'social_media',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_social_platform',
                            'label' => 'Platform',
                            'name' => 'platform',
                            'type' => 'select',
                            'choices' => array(
                                'twitter' => 'Twitter',
                                'facebook' => 'Facebook',
                                'instagram' => 'Instagram',
                                'linkedin' => 'LinkedIn',
                                'github' => 'GitHub',
                                'dribbble' => 'Dribbble',
                                'behance' => 'Behance',
                            ),
                        ),
                        array(
                            'key' => 'field_team_social_url',
                            'label' => 'Profile URL',
                            'name' => 'url',
                            'type' => 'url',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_team_achievements',
                    'label' => 'Achievements & Awards',
                    'name' => 'achievements',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_team_achievement_title',
                            'label' => 'Achievement Title',
                            'name' => 'title',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_team_achievement_year',
                            'label' => 'Year',
                            'name' => 'year',
                            'type' => 'number',
                            'min' => 1990,
                            'max' => 2030,
                        ),
                        array(
                            'key' => 'field_team_achievement_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 3,
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'team_member',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => 'Complete team member profile fields',
        ));
    }
}

/**
 * ACF Field Group: Product Information
 * E-commerce product fields with variations
 */
function acf_product_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key' => 'group_product_info',
            'title' => 'Product Information',
            'fields' => array(
                array(
                    'key' => 'field_product_basic_info',
                    'label' => 'Basic Information',
                    'name' => 'basic_info',
                    'type' => 'group',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_product_sku',
                            'label' => 'SKU',
                            'name' => 'sku',
                            'type' => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key' => 'field_product_price',
                            'label' => 'Price',
                            'name' => 'price',
                            'type' => 'number',
                            'required' => 1,
                            'min' => 0,
                            'step' => '0.01',
                        ),
                        array(
                            'key' => 'field_product_sale_price',
                            'label' => 'Sale Price',
                            'name' => 'sale_price',
                            'type' => 'number',
                            'min' => 0,
                            'step' => '0.01',
                        ),
                        array(
                            'key' => 'field_product_weight',
                            'label' => 'Weight (kg)',
                            'name' => 'weight',
                            'type' => 'number',
                            'min' => 0,
                            'step' => '0.01',
                        ),
                        array(
                            'key' => 'field_product_dimensions',
                            'label' => 'Dimensions',
                            'name' => 'dimensions',
                            'type' => 'group',
                            'sub_fields' => array(
                                array(
                                    'key' => 'field_product_length',
                                    'label' => 'Length (cm)',
                                    'name' => 'length',
                                    'type' => 'number',
                                    'min' => 0,
                                ),
                                array(
                                    'key' => 'field_product_width',
                                    'label' => 'Width (cm)',
                                    'name' => 'width',
                                    'type' => 'number',
                                    'min' => 0,
                                ),
                                array(
                                    'key' => 'field_product_height',
                                    'label' => 'Height (cm)',
                                    'name' => 'height',
                                    'type' => 'number',
                                    'min' => 0,
                                ),
                            ),
                        ),
                    ),
                ),
                array(
                    'key' => 'field_product_gallery',
                    'label' => 'Product Gallery',
                    'name' => 'gallery',
                    'type' => 'gallery',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'insert' => 'append',
                    'library' => 'all',
                ),
                array(
                    'key' => 'field_product_variations',
                    'label' => 'Product Variations',
                    'name' => 'variations',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_product_variation_name',
                            'label' => 'Variation Name',
                            'name' => 'name',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_product_variation_price',
                            'label' => 'Variation Price',
                            'name' => 'price',
                            'type' => 'number',
                            'min' => 0,
                            'step' => '0.01',
                        ),
                        array(
                            'key' => 'field_product_variation_stock',
                            'label' => 'Stock Quantity',
                            'name' => 'stock',
                            'type' => 'number',
                            'min' => 0,
                        ),
                        array(
                            'key' => 'field_product_variation_image',
                            'label' => 'Variation Image',
                            'name' => 'image',
                            'type' => 'image',
                            'return_format' => 'array',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_product_specifications',
                    'label' => 'Specifications',
                    'name' => 'specifications',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_product_spec_name',
                            'label' => 'Specification Name',
                            'name' => 'name',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_product_spec_value',
                            'label' => 'Specification Value',
                            'name' => 'value',
                            'type' => 'text',
                        ),
                    ),
                ),
                array(
                    'key' => 'field_product_reviews',
                    'label' => 'Customer Reviews',
                    'name' => 'reviews',
                    'type' => 'repeater',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_product_review_author',
                            'label' => 'Author',
                            'name' => 'author',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_product_review_rating',
                            'label' => 'Rating',
                            'name' => 'rating',
                            'type' => 'range',
                            'min' => 1,
                            'max' => 5,
                            'step' => 1,
                        ),
                        array(
                            'key' => 'field_product_review_comment',
                            'label' => 'Review',
                            'name' => 'comment',
                            'type' => 'textarea',
                            'rows' => 4,
                        ),
                        array(
                            'key' => 'field_product_review_date',
                            'label' => 'Review Date',
                            'name' => 'date',
                            'type' => 'date_picker',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'product',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'description' => 'E-commerce product information fields',
        ));
    }
}

/**
 * Template Functions for ACF Fields
 */

/**
 * Get hero section data
 */
function get_hero_section_data($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $hero_data = array(
        'layout' => get_field('hero_layout', $post_id) ?: 'full_width',
        'background' => get_field('hero_background', $post_id),
        'content' => get_field('hero_content', $post_id),
        'overlay' => get_field('hero_overlay', $post_id),
    );
    
    return $hero_data;
}

/**
 * Render hero section
 */
function render_hero_section($post_id = null) {
    $hero = get_hero_section_data($post_id);
    
    if (!$hero['content']['title']) {
        return;
    }
    
    $layout_class = 'hero-section hero-' . $hero['layout'];
    $overlay_style = '';
    
    if ($hero['overlay']['enable']) {
        $overlay_style = sprintf(
            'background-color: %s; opacity: %s;',
            $hero['overlay']['color'],
            $hero['overlay']['opacity'] / 100
        );
    }
    
    ?>
    <section class="<?php echo esc_attr($layout_class); ?>">
        <?php if ($hero['background']): ?>
            <div class="hero-background">
                <?php
                switch ($hero['background']['bg_type']) {
                    case 'image':
                        if ($hero['background']['bg_image']) {
                            echo wp_get_attachment_image(
                                $hero['background']['bg_image']['ID'],
                                'full',
                                false,
                                array('class' => 'hero-bg-image')
                            );
                        }
                        break;
                    case 'video':
                        if ($hero['background']['bg_video']) {
                            ?>
                            <video class="hero-bg-video" autoplay muted loop>
                                <source src="<?php echo esc_url($hero['background']['bg_video']['url']); ?>" type="video/mp4">
                            </video>
                            <?php
                        }
                        break;
                    case 'color':
                        if ($hero['background']['bg_color']) {
                            echo '<div class="hero-bg-color" style="background-color: ' . esc_attr($hero['background']['bg_color']) . ';"></div>';
                        }
                        break;
                    case 'gradient':
                        if ($hero['background']['bg_gradient']) {
                            $gradient = $hero['background']['bg_gradient'];
                            $gradient_style = sprintf(
                                'background: linear-gradient(%s, %s, %s);',
                                $gradient['direction'],
                                $gradient['start_color'],
                                $gradient['end_color']
                            );
                            echo '<div class="hero-bg-gradient" style="' . esc_attr($gradient_style) . '"></div>';
                        }
                        break;
                }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if ($hero['overlay']['enable']): ?>
            <div class="hero-overlay" style="<?php echo esc_attr($overlay_style); ?>"></div>
        <?php endif; ?>
        
        <div class="hero-content">
            <div class="container">
                <?php if ($hero['content']['title']): ?>
                    <h1 class="hero-title"><?php echo esc_html($hero['content']['title']); ?></h1>
                <?php endif; ?>
                
                <?php if ($hero['content']['subtitle']): ?>
                    <h2 class="hero-subtitle"><?php echo esc_html($hero['content']['subtitle']); ?></h2>
                <?php endif; ?>
                
                <?php if ($hero['content']['description']): ?>
                    <div class="hero-description">
                        <?php echo wp_kses_post($hero['content']['description']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($hero['content']['buttons']): ?>
                    <div class="hero-buttons">
                        <?php foreach ($hero['content']['buttons'] as $button): ?>
                            <a href="<?php echo esc_url($button['url']); ?>" 
                               class="btn btn-<?php echo esc_attr($button['style']); ?>">
                                <?php echo esc_html($button['text']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
}

/**
 * Get team member data
 */
function get_team_member_data($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    return array(
        'position' => get_field('position', $post_id),
        'department' => get_field('department', $post_id),
        'bio' => get_field('bio', $post_id),
        'skills' => get_field('skills', $post_id),
        'contact' => get_field('contact', $post_id),
        'social_media' => get_field('social_media', $post_id),
        'achievements' => get_field('achievements', $post_id),
    );
}

/**
 * Render team member card
 */
function render_team_member_card($post_id = null) {
    $member = get_team_member_data($post_id);
    $post_id = $post_id ?: get_the_ID();
    
    ?>
    <div class="team-member-card">
        <div class="member-image">
            <?php if (has_post_thumbnail($post_id)): ?>
                <?php echo get_the_post_thumbnail($post_id, 'medium'); ?>
            <?php endif; ?>
        </div>
        
        <div class="member-info">
            <h3 class="member-name"><?php echo get_the_title($post_id); ?></h3>
            
            <?php if ($member['position']): ?>
                <p class="member-position"><?php echo esc_html($member['position']); ?></p>
            <?php endif; ?>
            
            <?php if ($member['department']): ?>
                <span class="member-department"><?php echo esc_html(ucfirst($member['department'])); ?></span>
            <?php endif; ?>
            
            <?php if ($member['bio']): ?>
                <div class="member-bio">
                    <?php echo wp_kses_post(wp_trim_words($member['bio'], 20)); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($member['social_media']): ?>
                <div class="member-social">
                    <?php foreach ($member['social_media'] as $social): ?>
                        <a href="<?php echo esc_url($social['url']); ?>" 
                           class="social-link <?php echo esc_attr($social['platform']); ?>"
                           target="_blank" rel="noopener">
                            <i class="fab fa-<?php echo esc_attr($social['platform']); ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

// Initialize ACF field groups
add_action('acf/init', 'acf_hero_section_fields');
add_action('acf/init', 'acf_team_member_fields');
add_action('acf/init', 'acf_product_fields');
