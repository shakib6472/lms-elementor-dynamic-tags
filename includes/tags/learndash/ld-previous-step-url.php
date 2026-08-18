<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Permalink of the previous step in course order. Empty on the first step.
 */
class LD_Previous_Step_URL_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_previous_step_url';
    }

    public function get_title()
    {
        return __('Previous Step URL', 'kibworks-dynamic-tags-for-learndash');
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
        $step_id = $this->get_step_id();

        if (!$step_id) {
            return;
        }

        $url = LearnDash::get_adjacent_step_url($this->get_course_id(), $step_id, -1);

        if ('' === $url) {
            return;
        }

        echo esc_url($url);
    }
}
