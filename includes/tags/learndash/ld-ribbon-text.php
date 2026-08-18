<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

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
        return 'lms_ld_ribbon_text';
    }

    public function get_title()
    {
        return __('Ribbon Text', 'lms-elementor-dynamic-tags');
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
