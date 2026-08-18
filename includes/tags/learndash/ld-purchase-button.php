<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Purchase_button_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_purchase_button';
    }

    public function get_title()
    {
        return __('Purchase Button URL', 'kibworks-dynamic-tags-for-learndash');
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

        // Enrolled user with access -> send them to where they left off.
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();

            if (LearnDash::user_has_access($course_id, $user_id)) {
                $url = LearnDash::get_resume_step_url($course_id, $user_id);
            }
        }

        // No access, course already finished, or no step permalink -> enroll / purchase.
        if (empty($url)) {
            $url = LearnDash::get_purchase_url($course_id);
        }

        echo esc_url($url);
    }
}
