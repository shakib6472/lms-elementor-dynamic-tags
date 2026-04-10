<?php

class LMS_LearnDash_Helper
{
    /**
     * Helper Function For LearnDash - Construct
     */
    public function __construct()
    {
        add_action('template_redirect', array($this, 'enroll_in_free_courses'));
    }

    /**
     * Enroll logged-in user into a free LearnDash course
     * URL example: ?free_enroll=123
     */
    public function enroll_in_free_courses()
    {
        $is_requested = isset($_GET['free_enroll']) && !empty($_GET['free_enroll']); 

        if (!$is_requested) {
            return;
        }

        // User must be logged in
        if (!is_user_logged_in()) {
            return;
        }

        $user_id   = get_current_user_id();
        $course_id = absint($_GET['free_enroll']); 

        if (empty($course_id) || get_post_type($course_id) !== 'sfwd-courses') { 
            return;
        }

        // Check course price type
        $price_type = '';
        if (function_exists('learndash_get_setting')) {
            $price_type = learndash_get_setting($course_id, 'course_price_type');
        }
 

        /**
         * Only allow free/open courses
         * free  = free enrollment
         * open  = directly accessible
         */
        if (!in_array($price_type, array('free', 'open'), true)) { 
            return;
        }

        // Check if user already has access
        $has_access = false;
        if (function_exists('sfwd_lms_has_access')) {
            $has_access = sfwd_lms_has_access($course_id, $user_id);
        }
 

        if (!$has_access) {
            if (function_exists('ld_update_course_access')) {
                // false = add access, true = remove access
                ld_update_course_access($user_id, $course_id, false); 
            }
        }

        // Redirect to course page after enrollment
        $redirect_url = get_permalink($course_id);
        if (!$redirect_url) {
            $redirect_url = home_url('/');
        }

        wp_safe_redirect($redirect_url);
        exit;
    }
}

new LMS_LearnDash_Helper();