<?php


function wppcp_add_query_string($link, $query_str) {

    $build_url = $link;

    $query_comp = explode('&', $query_str);

    foreach ($query_comp as $param) {
        $params = explode('=', $param);
        $key = isset($params[0]) ? sanitize_text_field($params[0]) : '';
        $value = isset($params[1]) ? sanitize_text_field($params[1]) : '';
        $build_url = esc_url_raw(add_query_arg($key, $value, $build_url));
    }

    return $build_url;
}


function wppcp_current_page_url() {
  $url  = @( $_SERVER["HTTPS"] != 'on' ) ? sanitize_url('http://'.$_SERVER["SERVER_NAME"]) :  sanitize_url('https://'.$_SERVER["SERVER_NAME"]);
  $url .= sanitize_url( $_SERVER["REQUEST_URI"] );
  return $url;
}




function wppcp_get_client_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function wppcp_admin_templates_allowed_html(){
    $allowed_html = array(
            'div' => array( 'class' => array(), 'id' => array(), 'style' => array(), 'type' => array() ),
            'h2' => array( 'class' => array() ),
            'p' => array( 'class' => array()),
            'strong' => array( ),
            'br' => array( ),
            'a' => array( 'class' => array(),'href' => array() ),
            'span' => array( 'class' => array() ),
            'img' => array( 'src' => array(), 'class' => array() , 'style' => array() ),
            'select' => array( 'data-group-id' => array(), 'class' => array(), 'style' => array(), 'placeholder' => array(), 'name' => array(),            'id' => array(), 'selected' => array(),'multiple' => array(),
            ),
            'input' => array( 'type' => array(), 'name' => array(), 'value' => array(),'id' => array(),'class' => array(), 'checked' => array() ),
            'form' => array( 'method' => array(), 'action' => array(), 'class' => array() ),
            'table' => array( 'class' => array() ),
            'th' => array( 'class' => array(),'style' => array(),'colspan' => array() ),
            'td' => array( 'class' => array(),'style' => array() ),
            'tr' => array( 'class' => array(),'style' => array() ),
            'label' => array(),'ul' => array( 'id' =>  array() , 'class' =>  array()),'li' => array( 'id' =>  array() , 'class' =>  array(), 'data-role' =>  array() ),
            'textarea' => array( 'name' => array() , 'class' => array() ),    
            'option' => array( 'value' => array() , 'selected' => array() ),          
        );

    return $allowed_html;
}

/**
 * 403 response for restricted posts in REST. Returned as a WP_REST_Response
 * rather than a WP_Error: core (WP_REST_Posts_Controller::get_item calls
 * link_header() on the result) and other rest_prepare filters (e.g. WPML)
 * fatal when a rest_prepare_* filter returns a WP_Error.
 */
function wppcp_rest_forbidden_response() {
    return rest_convert_error_to_response(
        new WP_Error('rest_forbidden', esc_html__('You are not authorized to view this post.', 'wppcp'), array('status' => 403))
    );
}

function wppcp_rest_check_post_visibility($response, $post, $request) {

    if (!is_user_logged_in()) {

        $private_content_settings = get_option('wppcp_options');

        // Site lockdown
        $lockdown_data = isset($private_content_settings['site_lockdown']) ? $private_content_settings['site_lockdown'] : array();
        $site_lockdown_status = isset($lockdown_data['lockdown_status']) ? $lockdown_data['lockdown_status'] : 'disabled';
        if($site_lockdown_status == 'enabled' ) {
            $lockdown_allowed_posts = isset($lockdown_data['lockdown_allowed_posts']) ? (array) $lockdown_data['lockdown_allowed_posts'] : array();
            if(!in_array($post->ID,$lockdown_allowed_posts)){
                return wppcp_rest_forbidden_response();
            }            
        }

        // Global post restrictions        
        $global_post_restriction = isset($private_content_settings['global_post_restriction']) ? $private_content_settings['global_post_restriction'] : array();
        $restrict_all_posts_status = isset($global_post_restriction['restrict_all_posts_status']) ? $global_post_restriction['restrict_all_posts_status'] :'0';
        if($restrict_all_posts_status == '1' ) {
            return wppcp_rest_forbidden_response();
        }

        // Handle post/page restrictions
        $visibility = get_post_meta( $post->ID, '_wppcp_post_page_visibility', true );
        if( in_array( trim($visibility) , array('member','role','users') )   ){
            return wppcp_rest_forbidden_response();
        }
    }
    return $response;
}
// Late priority: other rest_prepare filters (e.g. WPML) expect a WP_REST_Response, not a WP_Error.
add_filter('rest_prepare_post', 'wppcp_rest_check_post_visibility', 999, 3);



function wppcp_rest_check_page_visibility($response, $post, $request) {               

    if (!is_user_logged_in()) {

        $private_content_settings = get_option('wppcp_options');

        // Site lockdown
        $lockdown_data = isset($private_content_settings['site_lockdown']) ? $private_content_settings['site_lockdown'] : array();
        $site_lockdown_status = isset($lockdown_data['lockdown_status']) ? $lockdown_data['lockdown_status'] : 'disabled';
        if($site_lockdown_status == 'enabled' ) {
            $lockdown_allowed_posts = isset($lockdown_data['lockdown_allowed_posts']) ? (array) $lockdown_data['lockdown_allowed_posts'] : array();
            if(!in_array($post->ID,$lockdown_allowed_posts)){
                return wppcp_rest_forbidden_response();
            }            
        }

        // Global post restrictions        
        $global_post_restriction = isset($private_content_settings['global_page_restriction']) ? $private_content_settings['global_page_restriction'] : array();
        $restrict_all_posts_status = isset($global_post_restriction['restrict_all_pages_status']) ? $global_post_restriction['restrict_all_pages_status'] :'0';
        if($restrict_all_posts_status == '1' ) {
            return wppcp_rest_forbidden_response();
        }

        // Handle post/page restrictions
        $visibility = get_post_meta( $post->ID, '_wppcp_post_page_visibility', true );
        if( in_array( trim($visibility) , array('member','role','users') )   ){
            return wppcp_rest_forbidden_response();
        }
    }
    return $response;
}
add_filter('rest_prepare_page', 'wppcp_rest_check_page_visibility', 999, 3);



/**
 * Exclude restricted posts from search queries.
 */
function exclude_restricted_posts_from_search( $query ) {
    // Ensure this is a search query or REST API search
    if ( ( $query->is_search && ! is_admin() && $query->is_main_query() ) || 
         ( defined( 'REST_REQUEST' ) && REST_REQUEST && isset( $query->query_vars['s'] ) ) ) {

        // Prevent infinite loop
        if ( doing_action( 'pre_get_posts' ) && apply_filters( 'disable_restriction_checks', false ) ) {
            return;
        }

        // Retrieve private content settings
        $private_content_settings = get_option( 'wppcp_options' );

        // 1. Handle Site Lockdown
        $lockdown_data = $private_content_settings['site_lockdown'] ?? array();
        if ( ( $lockdown_data['lockdown_status'] ?? 'disabled' ) === 'enabled' ) {
            $allowed_posts = $lockdown_data['lockdown_allowed_posts'] ?? array();
            $query->set( 'post__in', ! empty( $allowed_posts ) ? (array) $allowed_posts : array( 0 ) );
            return; // Lockdown applied, no need to proceed further
        }

        // 2. Handle Global Post Restrictions
        $global_restriction = $private_content_settings['global_page_restriction'] ?? array();
        if ( ( $global_restriction['restrict_all_pages_status'] ?? '0' ) === '1' ) {
            $query->set( 'post__in', array( 0 ) );
            return; // Global restriction applied
        }

        // 3. Handle Meta-Based Restrictions (applies to any post type)
        add_filter( 'disable_restriction_checks', '__return_true' ); // Disable restriction checks for get_posts
        $args = array(
            'post_type'   => 'any', // Include all post types
            'meta_query'  => array(
                array(
                    'key'     => '_wppcp_post_page_visibility', // Meta key for restricted posts
                    'value'   => array( 'member', 'role', 'users' ), // Values to block
                    'compare' => 'IN', // Match any value in the array
                ),
            ),
            'fields'      => 'ids', // Return only post IDs
            'post_status' => 'publish',
            'numberposts' => -1,
        );

        $restricted_posts = get_posts( $args );
        remove_filter( 'disable_restriction_checks', '__return_true' ); // Re-enable restriction checks

        if ( ! empty( $restricted_posts ) ) {
            $query->set( 'post__not_in', $restricted_posts );
        }
    }
}
add_filter( 'pre_get_posts', 'exclude_restricted_posts_from_search' );

