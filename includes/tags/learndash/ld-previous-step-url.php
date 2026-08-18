<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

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
        return 'lms_ld_previous_step_url';
    }

    public function get_title()
    {
        return __('Previous Step URL', 'lms-elementor-dynamic-tags');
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
