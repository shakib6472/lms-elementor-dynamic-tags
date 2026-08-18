<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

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
        return 'kbw_dt_parent_course_url';
    }

    public function get_title()
    {
        return __('Parent Course URL', 'kibworks-dynamic-tags-for-learndash');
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
