<?php
namespace LMS_EDT\Integrations;

if (!defined('ABSPATH')) {
    exit;
}

class LearnDash
{

    /**
     * Map the current post to a course id.
     *
     * Courses map to themselves; lessons, topics and quizzes map to their parent
     * course. Anything else (a normal page, the blog index, ...) returns 0 so the
     * caller can bail out instead of rendering garbage.
     */
    public static function resolve_course_id($post_id = 0)
    {
        $post_id = $post_id ? (int) $post_id : (int) get_the_ID();

        if (!$post_id) {
            return 0;
        }

        if (get_post_type($post_id) === 'sfwd-courses') {
            return $post_id;
        }

        if (function_exists('learndash_get_course_id')) {
            return (int) learndash_get_course_id($post_id);
        }

        return 0;
    }

    public static function get_price($course_id)
    {
        $meta = get_post_meta($course_id, '_sfwd-courses', true);

        if (!is_array($meta))
            return '';

        $type = $meta['sfwd-courses_course_price_type'] ?? '';
        $price = $meta['sfwd-courses_course_price'] ?? '';

        switch ($type) {
            case 'open':
                return __('Open', 'lms-elementor-dynamic-tags');
            case 'free':
                return __('Free', 'lms-elementor-dynamic-tags');
            case 'paynow':
                return $price;
            case 'subscribe':
                return $price . '/month';
            case 'closed':
                return $price;
            default:
                return $price;
        }
    }

    public static function get_price_type($course_id)
    {
        if (!function_exists('learndash_get_setting')) {
            return '';
        }

        return (string) learndash_get_setting($course_id, 'course_price_type');
    }

    /**
     * Count course steps, optionally filtered by post type.
     *
     * @param array $types e.g. ['sfwd-lessons']. Empty means every step type.
     */
    public static function get_step_count($course_id, $types = [])
    {
        if (!$course_id || !function_exists('learndash_get_course_steps')) {
            return 0;
        }

        $steps = learndash_get_course_steps($course_id, $types);

        return is_array($steps) ? count($steps) : 0;
    }

    /**
     * Permalink of the first step the user has not completed yet.
     * Returns '' when the course is finished or the data is unavailable.
     */
    public static function get_resume_step_url($course_id, $user_id)
    {
        if (!function_exists('learndash_get_course_steps') || !function_exists('learndash_get_step_permalink')) {
            return '';
        }

        $steps = learndash_get_course_steps($course_id, ['sfwd-lessons', 'sfwd-topic', 'sfwd-quiz']);

        if (empty($steps) || !is_array($steps)) {
            return '';
        }

        foreach ($steps as $step_id) {
            $is_complete = false;

            if (function_exists('learndash_user_progress_is_step_complete')) {
                $is_complete = learndash_user_progress_is_step_complete($user_id, $course_id, $step_id);
            }

            // First incomplete step = resume point.
            if (!$is_complete) {
                return (string) learndash_get_step_permalink($step_id, $course_id);
            }
        }

        return '';
    }

    public static function user_has_access($course_id, $user_id)
    {
        if (!$user_id || !function_exists('sfwd_lms_has_access')) {
            return false;
        }

        return (bool) sfwd_lms_has_access($course_id, $user_id);
    }

    /**
     * Self-enrollment URL handled by LMS_LearnDash_Helper on template_redirect.
     * add_query_arg keeps this correct when the permalink already carries a query
     * string (e.g. plain permalinks such as ?p=123).
     */
    public static function get_enroll_url($course_id)
    {
        return add_query_arg('free_enroll', $course_id, get_permalink($course_id));
    }

    /**
     * Where a user without access should be sent.
     *
     * free / open  -> self-enrollment URL
     * paid / closed -> the course's custom button URL, falling back to the course page
     */
    public static function get_purchase_url($course_id)
    {
        $price_type = self::get_price_type($course_id);

        if (in_array($price_type, ['free', 'open'], true)) {
            return self::get_enroll_url($course_id);
        }

        $purchase_url = '';

        if (function_exists('learndash_get_setting')) {
            $purchase_url = learndash_get_setting($course_id, 'custom_button_url');
        }

        return !empty($purchase_url) ? $purchase_url : get_permalink($course_id);
    }
}
