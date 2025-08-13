<?php
/**
 * FacetWP Professional Examples
 * 
 * This file contains professional examples of FacetWP configurations,
 * custom facets, and advanced filtering functionality.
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
 * FacetWP Integration Class
 */
class FacetWP_Professional_Integration {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_filter('facetwp_facet_sources', array($this, 'add_custom_sources'));
        add_filter('facetwp_indexer_query_args', array($this, 'modify_indexer_query'));
        add_filter('facetwp_facet_html', array($this, 'custom_facet_html'), 10, 2);
        add_filter('facetwp_template_html', array($this, 'custom_template_html'), 10, 2);
        add_action('facetwp_loaded', array($this, 'facetwp_loaded'));
    }
    
    /**
     * Initialize FacetWP integration
     */
    public function init() {
        // Register custom facets
        $this->register_custom_facets();
        
        // Register custom templates
        $this->register_custom_templates();
        
        // Add custom hooks
        $this->add_custom_hooks();
    }
    
    /**
     * Enqueue FacetWP scripts
     */
    public function enqueue_scripts() {
        if (class_exists('FacetWP')) {
            wp_enqueue_script('facetwp');
            
            // Custom FacetWP styles
            wp_enqueue_style(
                'facetwp-custom',
                get_template_directory_uri() . '/assets/css/facetwp-custom.css',
                array(),
                THEME_VERSION
            );
            
            // Custom FacetWP scripts
            wp_enqueue_script(
                'facetwp-custom',
                get_template_directory_uri() . '/assets/js/facetwp-custom.js',
                array('jquery', 'facetwp'),
                THEME_VERSION,
                true
            );
        }
    }
    
    /**
     * Register custom facets
     */
    private function register_custom_facets() {
        // Price Range Facet
        FWP()->helper->facet_types['price_range'] = new FacetWP_Facet_Price_Range();
        
        // Rating Facet
        FWP()->helper->facet_types['rating'] = new FacetWP_Facet_Rating();
        
        // Date Range Facet
        FWP()->helper->facet_types['date_range'] = new FacetWP_Facet_Date_Range();
        
        // Custom Checkboxes Facet
        FWP()->helper->facet_types['custom_checkboxes'] = new FacetWP_Facet_Custom_Checkboxes();
    }
    
    /**
     * Register custom templates
     */
    private function register_custom_templates() {
        // Product Grid Template
        FWP()->helper->templates['product_grid'] = array(
            'label' => 'Product Grid',
            'query_args' => array(
                'post_type' => 'product',
                'posts_per_page' => 12,
            ),
        );
        
        // Blog Archive Template
        FWP()->helper->templates['blog_archive'] = array(
            'label' => 'Blog Archive',
            'query_args' => array(
                'post_type' => 'post',
                'posts_per_page' => 9,
            ),
        );
        
        // Team Members Template
        FWP()->helper->templates['team_members'] = array(
            'label' => 'Team Members',
            'query_args' => array(
                'post_type' => 'team_member',
                'posts_per_page' => 12,
            ),
        );
    }
    
    /**
     * Add custom sources
     */
    public function add_custom_sources($sources) {
        // Add ACF fields as sources
        if (function_exists('get_field_objects')) {
            $sources['acf'] = array(
                'label' => 'ACF Fields',
                'choices' => $this->get_acf_fields(),
            );
        }
        
        // Add custom meta fields
        $sources['custom_meta'] = array(
            'label' => 'Custom Meta',
            'choices' => array(
                'product_price' => 'Product Price',
                'product_rating' => 'Product Rating',
                'product_brand' => 'Product Brand',
                'product_color' => 'Product Color',
                'product_size' => 'Product Size',
                'product_material' => 'Product Material',
                'product_availability' => 'Product Availability',
                'team_department' => 'Team Department',
                'team_position' => 'Team Position',
                'team_skills' => 'Team Skills',
                'service_category' => 'Service Category',
                'service_price' => 'Service Price',
                'service_duration' => 'Service Duration',
            ),
        );
        
        return $sources;
    }
    
    /**
     * Get ACF fields for FacetWP
     */
    private function get_acf_fields() {
        $fields = array();
        
        if (function_exists('get_field_objects')) {
            $field_objects = get_field_objects();
            
            if ($field_objects) {
                foreach ($field_objects as $field) {
                    $fields[$field['name']] = $field['label'];
                }
            }
        }
        
        return $fields;
    }
    
    /**
     * Modify indexer query
     */
    public function modify_indexer_query($args) {
        // Add custom post types to indexing
        if (!isset($args['post_type'])) {
            $args['post_type'] = array('post', 'page', 'product', 'team_member', 'service', 'testimonial');
        }
        
        // Add custom meta fields to indexing
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key' => 'product_price',
                'compare' => 'EXISTS',
            ),
            array(
                'key' => 'product_rating',
                'compare' => 'EXISTS',
            ),
            array(
                'key' => 'team_department',
                'compare' => 'EXISTS',
            ),
        );
        
        return $args;
    }
    
    /**
     * Custom facet HTML
     */
    public function custom_facet_html($output, $facet) {
        // Custom styling for specific facets
        switch ($facet['type']) {
            case 'price_range':
                $output = '<div class="facetwp-facet-price-range">' . $output . '</div>';
                break;
                
            case 'rating':
                $output = '<div class="facetwp-facet-rating">' . $output . '</div>';
                break;
                
            case 'date_range':
                $output = '<div class="facetwp-facet-date-range">' . $output . '</div>';
                break;
        }
        
        return $output;
    }
    
    /**
     * Custom template HTML
     */
    public function custom_template_html($output, $template) {
        // Add custom wrapper classes
        $output = '<div class="facetwp-template-' . $template['name'] . '">' . $output . '</div>';
        
        return $output;
    }
    
    /**
     * FacetWP loaded hook
     */
    public function facetwp_loaded() {
        // Add custom AJAX handlers
        add_action('wp_ajax_facetwp_custom_action', array($this, 'custom_ajax_handler'));
        add_action('wp_ajax_nopriv_facetwp_custom_action', array($this, 'custom_ajax_handler'));
    }
    
    /**
     * Custom AJAX handler
     */
    public function custom_ajax_handler() {
        // Handle custom AJAX requests
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'facetwp_custom_action':
                $this->handle_custom_action();
                break;
        }
        
        wp_die();
    }
    
    /**
     * Handle custom action
     */
    private function handle_custom_action() {
        // Custom logic here
        $response = array(
            'success' => true,
            'message' => 'Custom action completed',
        );
        
        wp_send_json($response);
    }
    
    /**
     * Add custom hooks
     */
    private function add_custom_hooks() {
        // Add custom filters
        add_filter('facetwp_preload_url_vars', array($this, 'preload_url_vars'));
        add_filter('facetwp_facet_render_args', array($this, 'facet_render_args'));
        add_filter('facetwp_query_args', array($this, 'query_args'));
    }
    
    /**
     * Preload URL variables
     */
    public function preload_url_vars($url_vars) {
        // Add custom URL variables
        $url_vars['custom_param'] = $_GET['custom_param'] ?? '';
        
        return $url_vars;
    }
    
    /**
     * Facet render arguments
     */
    public function facet_render_args($args) {
        // Modify facet render arguments
        if (isset($args['facet']['name']) && $args['facet']['name'] === 'price_range') {
            $args['facet']['min'] = 0;
            $args['facet']['max'] = 1000;
            $args['facet']['step'] = 10;
        }
        
        return $args;
    }
    
    /**
     * Query arguments
     */
    public function query_args($args) {
        // Modify query arguments
        if (isset($args['post_type']) && $args['post_type'] === 'product') {
            $args['meta_key'] = 'product_price';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
        }
        
        return $args;
    }
}

/**
 * Custom Facet Types
 */

/**
 * Price Range Facet
 */
class FacetWP_Facet_Price_Range {
    
    public function __construct() {
        $this->label = 'Price Range';
    }
    
    public function render($facet) {
        $output = '';
        $values = (array) $facet['values'];
        $selected_values = (array) $facet['selected_values'];
        
        $min = isset($facet['min']) ? $facet['min'] : 0;
        $max = isset($facet['max']) ? $facet['max'] : 1000;
        $step = isset($facet['step']) ? $facet['step'] : 10;
        
        $output .= '<div class="facetwp-price-range">';
        $output .= '<div class="price-slider" data-min="' . $min . '" data-max="' . $max . '" data-step="' . $step . '"></div>';
        $output .= '<div class="price-inputs">';
        $output .= '<input type="number" class="price-min" placeholder="Min" value="' . $min . '">';
        $output .= '<input type="number" class="price-max" placeholder="Max" value="' . $max . '">';
        $output .= '</div>';
        $output .= '</div>';
        
        return $output;
    }
    
    public function filter_posts($facet) {
        $selected_values = $facet['selected_values'];
        
        if (empty($selected_values)) {
            return 'continue';
        }
        
        $min_price = $selected_values[0] ?? 0;
        $max_price = $selected_values[1] ?? 1000;
        
        return array(
            'meta_query' => array(
                array(
                    'key' => 'product_price',
                    'value' => array($min_price, $max_price),
                    'type' => 'NUMERIC',
                    'compare' => 'BETWEEN',
                ),
            ),
        );
    }
}

/**
 * Rating Facet
 */
class FacetWP_Facet_Rating {
    
    public function __construct() {
        $this->label = 'Rating';
    }
    
    public function render($facet) {
        $output = '';
        $values = (array) $facet['values'];
        $selected_values = (array) $facet['selected_values'];
        
        $output .= '<div class="facetwp-rating">';
        
        for ($i = 5; $i >= 1; $i--) {
            $checked = in_array($i, $selected_values) ? 'checked' : '';
            $count = isset($values[$i]) ? $values[$i] : 0;
            
            $output .= '<label class="rating-option">';
            $output .= '<input type="checkbox" value="' . $i . '" ' . $checked . '>';
            $output .= '<span class="stars">';
            for ($j = 1; $j <= 5; $j++) {
                $star_class = $j <= $i ? 'star-filled' : 'star-empty';
                $output .= '<span class="star ' . $star_class . '">★</span>';
            }
            $output .= '</span>';
            $output .= '<span class="count">(' . $count . ')</span>';
            $output .= '</label>';
        }
        
        $output .= '</div>';
        
        return $output;
    }
    
    public function filter_posts($facet) {
        $selected_values = $facet['selected_values'];
        
        if (empty($selected_values)) {
            return 'continue';
        }
        
        return array(
            'meta_query' => array(
                array(
                    'key' => 'product_rating',
                    'value' => $selected_values,
                    'type' => 'NUMERIC',
                    'compare' => 'IN',
                ),
            ),
        );
    }
}

/**
 * Date Range Facet
 */
class FacetWP_Facet_Date_Range {
    
    public function __construct() {
        $this->label = 'Date Range';
    }
    
    public function render($facet) {
        $output = '';
        $selected_values = (array) $facet['selected_values'];
        
        $start_date = $selected_values[0] ?? '';
        $end_date = $selected_values[1] ?? '';
        
        $output .= '<div class="facetwp-date-range">';
        $output .= '<div class="date-inputs">';
        $output .= '<input type="date" class="date-start" placeholder="Start Date" value="' . $start_date . '">';
        $output .= '<input type="date" class="date-end" placeholder="End Date" value="' . $end_date . '">';
        $output .= '</div>';
        $output .= '</div>';
        
        return $output;
    }
    
    public function filter_posts($facet) {
        $selected_values = $facet['selected_values'];
        
        if (empty($selected_values) || count($selected_values) < 2) {
            return 'continue';
        }
        
        $start_date = $selected_values[0];
        $end_date = $selected_values[1];
        
        return array(
            'date_query' => array(
                array(
                    'after' => $start_date,
                    'before' => $end_date,
                    'inclusive' => true,
                ),
            ),
        );
    }
}

/**
 * Custom Checkboxes Facet
 */
class FacetWP_Facet_Custom_Checkboxes {
    
    public function __construct() {
        $this->label = 'Custom Checkboxes';
    }
    
    public function render($facet) {
        $output = '';
        $values = (array) $facet['values'];
        $selected_values = (array) $facet['selected_values'];
        
        $output .= '<div class="facetwp-custom-checkboxes">';
        
        foreach ($values as $value => $count) {
            $checked = in_array($value, $selected_values) ? 'checked' : '';
            
            $output .= '<label class="checkbox-option">';
            $output .= '<input type="checkbox" value="' . esc_attr($value) . '" ' . $checked . '>';
            $output .= '<span class="checkbox-label">' . esc_html($value) . '</span>';
            $output .= '<span class="count">(' . $count . ')</span>';
            $output .= '</label>';
        }
        
        $output .= '</div>';
        
        return $output;
    }
    
    public function filter_posts($facet) {
        $selected_values = $facet['selected_values'];
        
        if (empty($selected_values)) {
            return 'continue';
        }
        
        return array(
            'meta_query' => array(
                array(
                    'key' => $facet['source'],
                    'value' => $selected_values,
                    'compare' => 'IN',
                ),
            ),
        );
    }
}

/**
 * FacetWP Template Functions
 */

/**
 * Render product grid template
 */
function render_product_grid_template($template) {
    $output = '';
    
    if (have_posts()) {
        $output .= '<div class="product-grid">';
        
        while (have_posts()) {
            the_post();
            
            $product_price = get_post_meta(get_the_ID(), 'product_price', true);
            $product_rating = get_post_meta(get_the_ID(), 'product_rating', true);
            $product_brand = get_post_meta(get_the_ID(), 'product_brand', true);
            
            $output .= '<div class="product-item">';
            
            if (has_post_thumbnail()) {
                $output .= '<div class="product-image">';
                $output .= '<a href="' . get_permalink() . '">';
                $output .= get_the_post_thumbnail(get_the_ID(), 'medium');
                $output .= '</a>';
                $output .= '</div>';
            }
            
            $output .= '<div class="product-info">';
            $output .= '<h3><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';
            
            if ($product_brand) {
                $output .= '<p class="product-brand">' . esc_html($product_brand) . '</p>';
            }
            
            if ($product_price) {
                $output .= '<p class="product-price">$' . number_format($product_price, 2) . '</p>';
            }
            
            if ($product_rating) {
                $output .= '<div class="product-rating">';
                for ($i = 1; $i <= 5; $i++) {
                    $star_class = $i <= $product_rating ? 'star-filled' : 'star-empty';
                    $output .= '<span class="star ' . $star_class . '">★</span>';
                }
                $output .= '</div>';
            }
            
            $output .= '</div>';
            $output .= '</div>';
        }
        
        $output .= '</div>';
        
        // Pagination
        $output .= '<div class="facetwp-pager">';
        $output .= facetwp_display('pager');
        $output .= '</div>';
    } else {
        $output .= '<p>No products found.</p>';
    }
    
    return $output;
}

/**
 * Render team members template
 */
function render_team_members_template($template) {
    $output = '';
    
    if (have_posts()) {
        $output .= '<div class="team-grid">';
        
        while (have_posts()) {
            the_post();
            
            $position = get_post_meta(get_the_ID(), 'position', true);
            $department = get_post_meta(get_the_ID(), 'department', true);
            $email = get_post_meta(get_the_ID(), 'email', true);
            
            $output .= '<div class="team-member-item">';
            
            if (has_post_thumbnail()) {
                $output .= '<div class="member-image">';
                $output .= get_the_post_thumbnail(get_the_ID(), 'medium');
                $output .= '</div>';
            }
            
            $output .= '<div class="member-info">';
            $output .= '<h3>' . get_the_title() . '</h3>';
            
            if ($position) {
                $output .= '<p class="member-position">' . esc_html($position) . '</p>';
            }
            
            if ($department) {
                $output .= '<p class="member-department">' . esc_html($department) . '</p>';
            }
            
            if ($email) {
                $output .= '<p class="member-email"><a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>';
            }
            
            $output .= '<div class="member-excerpt">';
            $output .= wp_trim_words(get_the_excerpt(), 20);
            $output .= '</div>';
            
            $output .= '</div>';
            $output .= '</div>';
        }
        
        $output .= '</div>';
        
        // Pagination
        $output .= '<div class="facetwp-pager">';
        $output .= facetwp_display('pager');
        $output .= '</div>';
    } else {
        $output .= '<p>No team members found.</p>';
    }
    
    return $output;
}

/**
 * Initialize FacetWP integration
 */
if (class_exists('FacetWP')) {
    new FacetWP_Professional_Integration();
}

/**
 * Helper Functions
 */

/**
 * Get FacetWP facet values
 */
function get_facetwp_facet_values($facet_name) {
    if (!class_exists('FacetWP')) {
        return array();
    }
    
    $facet = FWP()->helper->get_facet_by_name($facet_name);
    
    if (!$facet) {
        return array();
    }
    
    return FWP()->facet->get_facet_values($facet);
}

/**
 * Check if FacetWP facet is selected
 */
function is_facetwp_facet_selected($facet_name, $value = null) {
    if (!class_exists('FacetWP')) {
        return false;
    }
    
    $facet = FWP()->helper->get_facet_by_name($facet_name);
    
    if (!$facet) {
        return false;
    }
    
    $selected_values = FWP()->facet->get_selected_values($facet);
    
    if ($value === null) {
        return !empty($selected_values);
    }
    
    return in_array($value, $selected_values);
}

/**
 * Get FacetWP template results count
 */
function get_facetwp_results_count($template_name = null) {
    if (!class_exists('FacetWP')) {
        return 0;
    }
    
    if ($template_name === null) {
        $template_name = FWP()->facet->template['name'];
    }
    
    $template = FWP()->helper->get_template_by_name($template_name);
    
    if (!$template) {
        return 0;
    }
    
    $query = FWP()->facet->query;
    
    return $query->found_posts;
}

/**
 * Render FacetWP search form
 */
function render_facetwp_search_form($template_name = null) {
    if (!class_exists('FacetWP')) {
        return '';
    }
    
    $output = '';
    
    $output .= '<div class="facetwp-search-form">';
    $output .= '<form class="facetwp-form">';
    
    // Search input
    $output .= '<div class="search-input">';
    $output .= '<input type="text" name="fwp_search" placeholder="Search...">';
    $output .= '<button type="submit">Search</button>';
    $output .= '</div>';
    
    // Facets
    if ($template_name) {
        $template = FWP()->helper->get_template_by_name($template_name);
        
        if ($template && isset($template['facets'])) {
            foreach ($template['facets'] as $facet_name) {
                $output .= '<div class="facet-wrapper">';
                $output .= facetwp_display('facet', $facet_name);
                $output .= '</div>';
            }
        }
    }
    
    $output .= '</form>';
    $output .= '</div>';
    
    return $output;
}

/**
 * Render FacetWP results summary
 */
function render_facetwp_results_summary($template_name = null) {
    if (!class_exists('FacetWP')) {
        return '';
    }
    
    $count = get_facetwp_results_count($template_name);
    
    $output = '<div class="facetwp-results-summary">';
    $output .= '<p>Showing ' . $count . ' results</p>';
    $output .= '</div>';
    
    return $output;
}

/**
 * Render FacetWP sort options
 */
function render_facetwp_sort_options($template_name = null) {
    if (!class_exists('FacetWP')) {
        return '';
    }
    
    $output = '';
    
    $output .= '<div class="facetwp-sort">';
    $output .= '<label>Sort by:</label>';
    $output .= '<select class="facetwp-sort-select">';
    $output .= '<option value="default">Default</option>';
    $output .= '<option value="title_asc">Title A-Z</option>';
    $output .= '<option value="title_desc">Title Z-A</option>';
    $output .= '<option value="date_desc">Newest First</option>';
    $output .= '<option value="date_asc">Oldest First</option>';
    $output .= '<option value="price_asc">Price Low to High</option>';
    $output .= '<option value="price_desc">Price High to Low</option>';
    $output .= '<option value="rating_desc">Highest Rated</option>';
    $output .= '</select>';
    $output .= '</div>';
    
    return $output;
}
