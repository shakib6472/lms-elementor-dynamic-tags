<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Permalink of the course the current lesson/topic/quiz belongs to.
 */
class LD_Parent_Course_URL_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_parent_course_url';
    }

    public function get_title()
    {
        return __('Parent Course URL', 'lms-elementor-dynamic-tags');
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

        $url = get_permalink($course_id);

        if (!$url) {
            return;
        }

        echo esc_url($url);
    }
}
