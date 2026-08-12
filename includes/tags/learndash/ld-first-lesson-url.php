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

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
        ];
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        $url = '';

        if (is_user_logged_in()) {
            $user_id = get_current_user_id();

            if (LearnDash::user_has_access($course_id, $user_id)) {
                $url = LearnDash::get_resume_step_url($course_id, $user_id);
            }
        }

        // No access or nothing left to resume -> the course page itself.
        if (empty($url)) {
            $url = get_permalink($course_id);
        }

        echo esc_url($url);
    }
}
