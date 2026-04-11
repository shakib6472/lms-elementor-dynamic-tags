<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Purchase_button_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_purchase_button';
    }

    public function get_title()
    {
        return __('Purchase Button URL', 'lms-elementor-dynamic-tags');
    }

    public function get_group()
    {
        return 'lms-learndash';
    }
    public function get_categories()
    {
        return [\Elementor\Modules\DynamicTags\Module::URL_CATEGORY];
    }

    public function get_fallback_purchase_url($course_id)
    {
        /**
         * Check If the course is free 
         * If the course is free, then provide the enrollment URL
         * Otherwise, provide purchase/custom button URL if available
         */
        $course_url = get_permalink($course_id);


        $purchase_url = '';
        $price_type = '';

        // Get course price type (open / free / closed / buy now / subscribe)
        if (function_exists('learndash_get_setting')) {
            $price_type = learndash_get_setting($course_id, 'course_price_type');
        }

        // 1️⃣ FREE or OPEN course → enrollment happens via course page
        if ($price_type === 'open' || $price_type === 'free') {

            // For free courses, the course page itself is the entry point
            return $course_url . '?free_enroll=' . $course_id;
        } else {

            // 2️⃣ PAID / CLOSED course → use custom button URL if exists
            if (function_exists('learndash_get_setting')) {
                $purchase_url = learndash_get_setting($course_id, 'custom_button_url');
            }

            if (!empty($purchase_url)) {
                return $purchase_url;
            } else {
                return $course_url;
            }
        }
    }

    public function render()
    {
        $course_id = get_the_ID();
        $fallback_url = $this->get_fallback_purchase_url($course_id);

        // Not logged in = fallback to current course/post URL
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();
            // No access = fallback
            if (function_exists('sfwd_lms_has_access') && sfwd_lms_has_access($course_id, $user_id)) {
                $next_step_id = 0;

                // Get all steps only for THIS course
                if (function_exists('learndash_get_course_steps')) {
                    $course_steps = learndash_get_course_steps($course_id, array('sfwd-lessons', 'sfwd-topic', 'sfwd-quiz'));
                    if (!empty($course_steps) && is_array($course_steps)) {
                        foreach ($course_steps as $step_id) {
                            $is_complete = false;

                            if (function_exists('learndash_user_progress_is_step_complete')) {
                                $is_complete = learndash_user_progress_is_step_complete($user_id, $course_id, $step_id);
                            }
                            // First incomplete step = resume point
                            if (!$is_complete) {
                                $next_step_id = $step_id;
                                break;
                            }
                        }
                    }
                }
                if (!empty($next_step_id)) {
                    $next_step_url = learndash_get_step_permalink($next_step_id, $course_id);

                    if ($next_step_url) {
                        echo esc_url($next_step_url);
                    } else {
                        echo esc_url($fallback_url);
                    }
                } else {
                    echo esc_url($fallback_url);
                }

            } else {

                /**
                 * Check If the course is free 
                 * If the course is free, then provide the enrollment URL
                 * Otherwise, provide purchase/custom button URL if available
                 */

                $purchase_url = '';
                $price_type = '';

                // Get course price type (open / free / closed / buy now / subscribe)
                if (function_exists('learndash_get_setting')) {
                    $price_type = learndash_get_setting($course_id, 'course_price_type');
                }

                // 1️⃣ FREE or OPEN course → enrollment happens via course page
                if ($price_type === 'open' || $price_type === 'free') {

                    // For free courses, the course page itself is the entry point
                    echo $fallback_url . '?free_enroll=' . $course_id;
                } else {

                    // 2️⃣ PAID / CLOSED course → use custom button URL if exists
                    if (function_exists('learndash_get_setting')) {
                        $purchase_url = learndash_get_setting($course_id, 'custom_button_url');
                    }

                    if (!empty($purchase_url)) {
                        echo $purchase_url;
                    } else {
                        echo $fallback_url;
                    }
                }
            }
        } else {
            echo  $fallback_url;
        }
    } 

}