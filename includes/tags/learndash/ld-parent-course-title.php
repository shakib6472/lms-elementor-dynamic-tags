<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Title of the course the current lesson/topic/quiz belongs to.
 */
class LD_Parent_Course_Title_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_parent_course_title';
    }

    public function get_title()
    {
        return __('Parent Course Title', 'lms-elementor-dynamic-tags');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        echo esc_html(get_the_title($course_id));
    }
}
