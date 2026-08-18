<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Progress_Percentage_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_progress_percentage';
    }

    public function get_title()
    {
        return __('Course Progress %', 'kibworks-dynamic-tags-for-learndash');
    }

    /**
     * NUMBER so it can drive the Progress Bar widget directly. The output stays
     * a bare integer for that reason - add the "%" sign in the widget.
     */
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

        echo (int) LearnDash::get_progress_percentage($course_id, get_current_user_id());
    }
}
