<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Course Grid ribbon text - the badge shown on a course card ("New", "Popular").
 */
class LD_Ribbon_Text_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_ribbon_text';
    }

    public function get_title()
    {
        return __('Ribbon Text', 'kibworks-dynamic-tags-for-learndash');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        echo esc_html(LearnDash::get_grid_field($course_id, 'ribbon'));
    }
}
