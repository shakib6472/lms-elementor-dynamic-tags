<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Progress_Completed_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_progress_completed';
    }

    public function get_title()
    {
        return __('Completed Steps', 'kibworks-dynamic-tags-for-learndash');
    }

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::NUMBER_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
        ];
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id || !is_user_logged_in()) {
            echo 0;
            return;
        }

        $progress = LearnDash::get_progress($course_id, get_current_user_id());

        echo (int) $progress['completed'];
    }
}
