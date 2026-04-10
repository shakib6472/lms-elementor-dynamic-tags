<?php
namespace LMS_EDT\Integrations;

if (!defined('ABSPATH')) {
    exit;
}

class LearnDash
{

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

    public static function get_total_lessons($course_id)
    {
        $steps = get_post_meta($course_id, 'ld_course_steps', true);

        // Navigate the array to find the sfwd-lessons node
        if (isset($steps[0]['steps']['h']['sfwd-lessons']) && is_array($steps[0]['steps']['h']['sfwd-lessons'])) {
            return count($steps[0]['steps']['h']['sfwd-lessons']);
        }

        return 0; // Return 0 if there are no lessons
    }


}