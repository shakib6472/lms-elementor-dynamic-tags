<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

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
        return 'kbw_dt_parent_course_title';
    }

    public function get_title()
    {
        return __('Parent Course Title', 'kibworks-dynamic-tags-for-learndash');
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
