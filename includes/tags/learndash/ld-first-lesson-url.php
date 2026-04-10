<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_First_Lesson_URL_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_first_lesson_url';
    }

    public function get_title()
    {
        return __('First Lesson URL', 'lms-elementor-dynamic-tags');
    }

    public function get_group()
    {
        return 'lms-learndash';
    }
    public function get_categories()
    {
        return [\Elementor\Modules\DynamicTags\Module::URL_CATEGORY];
    }

    public function render()
    {
        $course_id = get_the_ID();

        $fallback_url = get_permalink($course_id);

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
                echo esc_url($fallback_url);
            }
        } else {
            echo esc_url($fallback_url);
        }
    }


}