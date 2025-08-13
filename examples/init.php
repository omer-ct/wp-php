<?php
/**
 * Theme Initialization File
 * 
 * This file handles all theme initialization, registration, and setup.
 * It's the main entry point for theme functionality.
 * 
 * @package WordPress
 * @subpackage Professional-Theme
 * @version 1.0.0
 * @author Your Name
 * @license GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Constants
 */
define('THEME_VERSION', '1.0.0');
define('THEME_NAME', 'Professional Theme');
define('THEME_SLUG', 'professional-theme');
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());
define('THEME_ASSETS', THEME_URI . '/assets');
define('THEME_INC', THEME_DIR . '/inc');
define('THEME_TEMPLATES', THEME_DIR . '/template-parts');

/**
 * Theme Setup Class
 */
class Professional_Theme_Setup {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('after_setup_theme', array($this, 'theme_setup'));
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        add_action('widgets_init', array($this, 'widgets_init'));
        add_action('customize_register', array($this, 'customize_register'));
        
        // Load required files
        $this->load_dependencies();
    }
    
    /**
     * Load theme dependencies
     */
    private function load_dependencies() {
        // Core functionality
        require_once THEME_INC . '/theme-setup.php';
        require_once THEME_INC . '/customizer.php';
        require_once THEME_INC . '/widgets.php';
        require_once THEME_INC . '/shortcodes.php';
        require_once THEME_INC . '/utilities.php';
        require_once THEME_INC . '/template-functions.php';
        require_once THEME_INC . '/template-tags.php';
        
        // Custom post types and taxonomies
        require_once THEME_INC . '/post-types.php';
        require_once THEME_INC . '/taxonomies.php';
        
        // Plugin integrations
        if (class_exists('ACF')) {
            require_once THEME_INC . '/acf-integration.php';
        }
        
        if (class_exists('WooCommerce')) {
            require_once THEME_INC . '/woocommerce.php';
        }
        
        // Development tools
        if (WP_DEBUG) {
            require_once THEME_INC . '/debug.php';
        }
    }
    
    /**
     * Theme setup
     */
    public function theme_setup() {
        // Add theme support for various features
        add_theme_support('post-thumbnails');
        add_theme_support('title-tag');
        add_theme_support('custom-logo', array(
            'height' => 100,
            'width' => 400,
            'flex-height' => true,
            'flex-width' => true,
        ));
        add_theme_support('custom-background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        ));
        add_theme_support('custom-header', array(
            'default-image' => '',
            'default-text-color' => '000000',
            'width' => 1200,
            'height' => 300,
            'flex-width' => true,
            'flex-height' => true,
        ));
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));
        add_theme_support('post-formats', array(
            'aside',
            'image',
            'video',
            'quote',
            'link',
            'gallery',
            'audio',
        ));
        add_theme_support('automatic-feed-links');
        add_theme_support('responsive-embeds');
        add_theme_support('editor-styles');
        add_theme_support('wp-block-styles');
        add_theme_support('align-wide');
        
        // Add editor styles
        add_editor_style('assets/css/editor-style.css');
        
        // Register navigation menus
        register_nav_menus(array(
            'primary' => __('Primary Menu', THEME_SLUG),
            'secondary' => __('Secondary Menu', THEME_SLUG),
            'footer' => __('Footer Menu', THEME_SLUG),
            'mobile' => __('Mobile Menu', THEME_SLUG),
            'social' => __('Social Media Menu', THEME_SLUG),
        ));
        
        // Add custom image sizes
        add_image_size('hero-large', 1920, 800, true);
        add_image_size('hero-medium', 1200, 600, true);
        add_image_size('featured-large', 800, 400, true);
        add_image_size('featured-medium', 600, 300, true);
        add_image_size('featured-small', 400, 200, true);
        add_image_size('thumbnail-large', 300, 300, true);
        add_image_size('thumbnail-medium', 200, 200, true);
        add_image_size('thumbnail-small', 150, 150, true);
        
        // Set content width
        if (!isset($content_width)) {
            $content_width = 1200;
        }
    }
    
    /**
     * Initialize theme
     */
    public function init() {
        // Load text domain
        load_theme_textdomain(THEME_SLUG, THEME_DIR . '/languages');
        
        // Register custom post types
        $this->register_post_types();
        
        // Register custom taxonomies
        $this->register_taxonomies();
        
        // Add custom capabilities
        $this->add_custom_capabilities();
        
        // Initialize theme options
        $this->init_theme_options();
    }
    
    /**
     * Enqueue frontend scripts and styles
     */
    public function enqueue_scripts() {
        // Enqueue styles
        wp_enqueue_style(
            THEME_SLUG . '-style',
            get_stylesheet_uri(),
            array(),
            THEME_VERSION
        );
        
        wp_enqueue_style(
            THEME_SLUG . '-main',
            THEME_ASSETS . '/css/main.css',
            array(),
            THEME_VERSION
        );
        
        // Google Fonts
        wp_enqueue_style(
            THEME_SLUG . '-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap',
            array(),
            null
        );
        
        // Font Awesome
        wp_enqueue_style(
            THEME_SLUG . '-fontawesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
            array(),
            '6.0.0'
        );
        
        // Enqueue scripts
        wp_enqueue_script(
            THEME_SLUG . '-main',
            THEME_ASSETS . '/js/main.js',
            array('jquery'),
            THEME_VERSION,
            true
        );
        
        // Localize script for AJAX
        wp_localize_script(THEME_SLUG . '-main', 'themeAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('theme_nonce'),
            'homeurl' => home_url(),
        ));
        
        // Conditional scripts
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
        
        if (is_single()) {
            wp_enqueue_script(
                THEME_SLUG . '-single',
                THEME_ASSETS . '/js/single.js',
                array('jquery'),
                THEME_VERSION,
                true
            );
        }
        
        if (is_page_template('page-contact.php')) {
            wp_enqueue_script(
                THEME_SLUG . '-contact',
                THEME_ASSETS . '/js/contact.js',
                array('jquery'),
                THEME_VERSION,
                true
            );
        }
        
        // WooCommerce specific scripts
        if (class_exists('WooCommerce')) {
            if (is_woocommerce() || is_cart() || is_checkout()) {
                wp_enqueue_script(
                    THEME_SLUG . '-woocommerce',
                    THEME_ASSETS . '/js/woocommerce.js',
                    array('jquery'),
                    THEME_VERSION,
                    true
                );
            }
        }
    }
    
    /**
     * Enqueue admin scripts
     */
    public function admin_scripts($hook) {
        // Only load on post edit screens
        if ('post.php' === $hook || 'post-new.php' === $hook) {
            wp_enqueue_script(
                THEME_SLUG . '-admin',
                THEME_ASSETS . '/js/admin.js',
                array('jquery'),
                THEME_VERSION,
                true
            );
            
            wp_enqueue_style(
                THEME_SLUG . '-admin',
                THEME_ASSETS . '/css/admin.css',
                array(),
                THEME_VERSION
            );
        }
    }
    
    /**
     * Register widget areas
     */
    public function widgets_init() {
        register_sidebar(array(
            'name' => __('Primary Sidebar', THEME_SLUG),
            'id' => 'sidebar-1',
            'description' => __('Add widgets here to appear in your sidebar.', THEME_SLUG),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ));
        
        register_sidebar(array(
            'name' => __('Footer Widget Area 1', THEME_SLUG),
            'id' => 'footer-1',
            'description' => __('Add widgets here to appear in footer.', THEME_SLUG),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>',
        ));
        
        register_sidebar(array(
            'name' => __('Footer Widget Area 2', THEME_SLUG),
            'id' => 'footer-2',
            'description' => __('Add widgets here to appear in footer.', THEME_SLUG),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>',
        ));
        
        register_sidebar(array(
            'name' => __('Footer Widget Area 3', THEME_SLUG),
            'id' => 'footer-3',
            'description' => __('Add widgets here to appear in footer.', THEME_SLUG),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>',
        ));
        
        register_sidebar(array(
            'name' => __('Homepage Widget Area', THEME_SLUG),
            'id' => 'homepage-widgets',
            'description' => __('Add widgets here to appear on homepage.', THEME_SLUG),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        ));
        
        // Register custom widgets
        register_widget('Theme_Recent_Posts_Widget');
        register_widget('Theme_Social_Media_Widget');
        register_widget('Theme_Contact_Info_Widget');
    }
    
    /**
     * Customize register
     */
    public function customize_register($wp_customize) {
        // Add theme options section
        $wp_customize->add_section('theme_options', array(
            'title' => __('Theme Options', THEME_SLUG),
            'priority' => 30,
        ));
        
        // Primary color setting
        $wp_customize->add_setting('primary_color', array(
            'default' => '#007cba',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
            'label' => __('Primary Color', THEME_SLUG),
            'section' => 'theme_options',
            'settings' => 'primary_color',
        )));
        
        // Secondary color setting
        $wp_customize->add_setting('secondary_color', array(
            'default' => '#6c757d',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
            'label' => __('Secondary Color', THEME_SLUG),
            'section' => 'theme_options',
            'settings' => 'secondary_color',
        )));
        
        // Footer text setting
        $wp_customize->add_setting('footer_text', array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        
        $wp_customize->add_control('footer_text', array(
            'label' => __('Footer Text', THEME_SLUG),
            'section' => 'theme_options',
            'type' => 'text',
        ));
        
        // Social media settings
        $social_networks = array('facebook', 'twitter', 'instagram', 'linkedin', 'youtube');
        
        foreach ($social_networks as $network) {
            $wp_customize->add_setting("social_{$network}", array(
                'default' => '',
                'sanitize_callback' => 'esc_url_raw',
            ));
            
            $wp_customize->add_control("social_{$network}", array(
                'label' => ucfirst($network) . ' URL',
                'section' => 'theme_options',
                'type' => 'url',
            ));
        }
    }
    
    /**
     * Register custom post types
     */
    private function register_post_types() {
        // Team Members
        register_post_type('team_member', array(
            'labels' => array(
                'name' => __('Team Members', THEME_SLUG),
                'singular_name' => __('Team Member', THEME_SLUG),
                'add_new' => __('Add New', THEME_SLUG),
                'add_new_item' => __('Add New Team Member', THEME_SLUG),
                'edit_item' => __('Edit Team Member', THEME_SLUG),
                'new_item' => __('New Team Member', THEME_SLUG),
                'view_item' => __('View Team Member', THEME_SLUG),
                'search_items' => __('Search Team Members', THEME_SLUG),
                'not_found' => __('No team members found', THEME_SLUG),
                'not_found_in_trash' => __('No team members found in trash', THEME_SLUG),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-groups',
            'rewrite' => array('slug' => 'team'),
        ));
        
        // Testimonials
        register_post_type('testimonial', array(
            'labels' => array(
                'name' => __('Testimonials', THEME_SLUG),
                'singular_name' => __('Testimonial', THEME_SLUG),
                'add_new' => __('Add New', THEME_SLUG),
                'add_new_item' => __('Add New Testimonial', THEME_SLUG),
                'edit_item' => __('Edit Testimonial', THEME_SLUG),
                'new_item' => __('New Testimonial', THEME_SLUG),
                'view_item' => __('View Testimonial', THEME_SLUG),
                'search_items' => __('Search Testimonials', THEME_SLUG),
                'not_found' => __('No testimonials found', THEME_SLUG),
                'not_found_in_trash' => __('No testimonials found in trash', THEME_SLUG),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-format-quote',
            'rewrite' => array('slug' => 'testimonials'),
        ));
        
        // Services
        register_post_type('service', array(
            'labels' => array(
                'name' => __('Services', THEME_SLUG),
                'singular_name' => __('Service', THEME_SLUG),
                'add_new' => __('Add New', THEME_SLUG),
                'add_new_item' => __('Add New Service', THEME_SLUG),
                'edit_item' => __('Edit Service', THEME_SLUG),
                'new_item' => __('New Service', THEME_SLUG),
                'view_item' => __('View Service', THEME_SLUG),
                'search_items' => __('Search Services', THEME_SLUG),
                'not_found' => __('No services found', THEME_SLUG),
                'not_found_in_trash' => __('No services found in trash', THEME_SLUG),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-admin-tools',
            'rewrite' => array('slug' => 'services'),
        ));
    }
    
    /**
     * Register custom taxonomies
     */
    private function register_taxonomies() {
        // Team Department
        register_taxonomy('team_department', 'team_member', array(
            'labels' => array(
                'name' => __('Departments', THEME_SLUG),
                'singular_name' => __('Department', THEME_SLUG),
                'search_items' => __('Search Departments', THEME_SLUG),
                'all_items' => __('All Departments', THEME_SLUG),
                'parent_item' => __('Parent Department', THEME_SLUG),
                'parent_item_colon' => __('Parent Department:', THEME_SLUG),
                'edit_item' => __('Edit Department', THEME_SLUG),
                'update_item' => __('Update Department', THEME_SLUG),
                'add_new_item' => __('Add New Department', THEME_SLUG),
                'new_item_name' => __('New Department Name', THEME_SLUG),
                'menu_name' => __('Departments', THEME_SLUG),
            ),
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'department'),
        ));
        
        // Service Category
        register_taxonomy('service_category', 'service', array(
            'labels' => array(
                'name' => __('Service Categories', THEME_SLUG),
                'singular_name' => __('Service Category', THEME_SLUG),
                'search_items' => __('Search Service Categories', THEME_SLUG),
                'all_items' => __('All Service Categories', THEME_SLUG),
                'parent_item' => __('Parent Service Category', THEME_SLUG),
                'parent_item_colon' => __('Parent Service Category:', THEME_SLUG),
                'edit_item' => __('Edit Service Category', THEME_SLUG),
                'update_item' => __('Update Service Category', THEME_SLUG),
                'add_new_item' => __('Add New Service Category', THEME_SLUG),
                'new_item_name' => __('New Service Category Name', THEME_SLUG),
                'menu_name' => __('Service Categories', THEME_SLUG),
            ),
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'service-category'),
        ));
    }
    
    /**
     * Add custom capabilities
     */
    private function add_custom_capabilities() {
        // Add custom capabilities for team members
        $admin_role = get_role('administrator');
        
        if ($admin_role) {
            $admin_role->add_cap('manage_team_members');
            $admin_role->add_cap('edit_team_members');
            $admin_role->add_cap('delete_team_members');
        }
    }
    
    /**
     * Initialize theme options
     */
    private function init_theme_options() {
        // Set default options if they don't exist
        if (!get_option('theme_primary_color')) {
            update_option('theme_primary_color', '#007cba');
        }
        
        if (!get_option('theme_secondary_color')) {
            update_option('theme_secondary_color', '#6c757d');
        }
    }
}

/**
 * Initialize theme
 */
new Professional_Theme_Setup();

/**
 * Custom Widget Classes
 */

/**
 * Recent Posts Widget
 */
class Theme_Recent_Posts_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'theme_recent_posts',
            __('Theme Recent Posts', THEME_SLUG),
            array('description' => __('Display recent posts with custom options', THEME_SLUG))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $number = !empty($instance['number']) ? absint($instance['number']) : 5;
        $show_date = !empty($instance['show_date']) ? (bool) $instance['show_date'] : false;
        $show_thumbnail = !empty($instance['show_thumbnail']) ? (bool) $instance['show_thumbnail'] : false;
        
        echo $args['before_widget'];
        
        if (!empty($title)) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }
        
        $recent_posts = get_posts(array(
            'posts_per_page' => $number,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        if ($recent_posts) {
            echo '<ul class="recent-posts-widget">';
            foreach ($recent_posts as $post) {
                echo '<li class="recent-post-item">';
                
                if ($show_thumbnail && has_post_thumbnail($post->ID)) {
                    echo '<div class="post-thumbnail">';
                    echo '<a href="' . get_permalink($post->ID) . '">';
                    echo get_the_post_thumbnail($post->ID, 'thumbnail');
                    echo '</a>';
                    echo '</div>';
                }
                
                echo '<div class="post-content">';
                echo '<h4><a href="' . get_permalink($post->ID) . '">' . get_the_title($post->ID) . '</a></h4>';
                
                if ($show_date) {
                    echo '<span class="post-date">' . get_the_date('', $post->ID) . '</span>';
                }
                
                echo '</div>';
                echo '</li>';
            }
            echo '</ul>';
        }
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $number = !empty($instance['number']) ? absint($instance['number']) : 5;
        $show_date = !empty($instance['show_date']) ? (bool) $instance['show_date'] : false;
        $show_thumbnail = !empty($instance['show_thumbnail']) ? (bool) $instance['show_thumbnail'] : false;
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('number'); ?>">Number of posts:</label>
            <input class="tiny-text" id="<?php echo $this->get_field_id('number'); ?>" name="<?php echo $this->get_field_name('number'); ?>" type="number" step="1" min="1" value="<?php echo $number; ?>" size="3">
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_date); ?> id="<?php echo $this->get_field_id('show_date'); ?>" name="<?php echo $this->get_field_name('show_date'); ?>">
            <label for="<?php echo $this->get_field_id('show_date'); ?>">Display post date?</label>
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_thumbnail); ?> id="<?php echo $this->get_field_id('show_thumbnail'); ?>" name="<?php echo $this->get_field_name('show_thumbnail'); ?>">
            <label for="<?php echo $this->get_field_id('show_thumbnail'); ?>">Display post thumbnail?</label>
        </p>
        
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['number'] = (!empty($new_instance['number'])) ? absint($new_instance['number']) : 5;
        $instance['show_date'] = (!empty($new_instance['show_date'])) ? 1 : 0;
        $instance['show_thumbnail'] = (!empty($new_instance['show_thumbnail'])) ? 1 : 0;
        
        return $instance;
    }
}

/**
 * Social Media Widget
 */
class Theme_Social_Media_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'theme_social_media',
            __('Theme Social Media', THEME_SLUG),
            array('description' => __('Display social media links', THEME_SLUG))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Follow Us', THEME_SLUG);
        
        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];
        
        $social_links = array(
            'facebook' => get_theme_mod('social_facebook'),
            'twitter' => get_theme_mod('social_twitter'),
            'instagram' => get_theme_mod('social_instagram'),
            'linkedin' => get_theme_mod('social_linkedin'),
            'youtube' => get_theme_mod('social_youtube'),
        );
        
        echo '<div class="social-media-widget">';
        foreach ($social_links as $network => $url) {
            if (!empty($url)) {
                echo '<a href="' . esc_url($url) . '" class="social-link ' . $network . '" target="_blank" rel="noopener">';
                echo '<i class="fab fa-' . $network . '"></i>';
                echo '</a>';
            }
        }
        echo '</div>';
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>This widget displays social media links from theme customizer settings.</p>
        
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        
        return $instance;
    }
}

/**
 * Contact Info Widget
 */
class Theme_Contact_Info_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'theme_contact_info',
            __('Theme Contact Info', THEME_SLUG),
            array('description' => __('Display contact information', THEME_SLUG))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Contact Info', THEME_SLUG);
        $address = !empty($instance['address']) ? $instance['address'] : '';
        $phone = !empty($instance['phone']) ? $instance['phone'] : '';
        $email = !empty($instance['email']) ? $instance['email'] : '';
        
        echo $args['before_widget'];
        echo $args['before_title'] . esc_html($title) . $args['after_title'];
        
        echo '<div class="contact-info-widget">';
        
        if ($address) {
            echo '<div class="contact-item">';
            echo '<i class="fas fa-map-marker-alt"></i>';
            echo '<span>' . esc_html($address) . '</span>';
            echo '</div>';
        }
        
        if ($phone) {
            echo '<div class="contact-item">';
            echo '<i class="fas fa-phone"></i>';
            echo '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>';
            echo '</div>';
        }
        
        if ($email) {
            echo '<div class="contact-item">';
            echo '<i class="fas fa-envelope"></i>';
            echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
            echo '</div>';
        }
        
        echo '</div>';
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $address = !empty($instance['address']) ? $instance['address'] : '';
        $phone = !empty($instance['phone']) ? $instance['phone'] : '';
        $email = !empty($instance['email']) ? $instance['email'] : '';
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('address'); ?>">Address:</label>
            <textarea class="widefat" id="<?php echo $this->get_field_id('address'); ?>" name="<?php echo $this->get_field_name('address'); ?>" rows="3"><?php echo esc_textarea($address); ?></textarea>
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('phone'); ?>">Phone:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('phone'); ?>" name="<?php echo $this->get_field_name('phone'); ?>" type="text" value="<?php echo esc_attr($phone); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('email'); ?>">Email:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('email'); ?>" name="<?php echo $this->get_field_name('email'); ?>" type="email" value="<?php echo esc_attr($email); ?>">
        </p>
        
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['address'] = (!empty($new_instance['address'])) ? strip_tags($new_instance['address']) : '';
        $instance['phone'] = (!empty($new_instance['phone'])) ? strip_tags($new_instance['phone']) : '';
        $instance['email'] = (!empty($new_instance['email'])) ? sanitize_email($new_instance['email']) : '';
        
        return $instance;
    }
}
