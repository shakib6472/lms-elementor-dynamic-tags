<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_First_Lesson_URL_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_first_lesson_url';
    }

    public function get_title()
    {
        return __('First Lesson URL', 'kibworks-dynamic-tags-for-learndash');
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
