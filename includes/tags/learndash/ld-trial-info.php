<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Trial terms for subscription courses, e.g. "7 days free trial".
 * Renders nothing when the course has no trial, which makes it safe to leave
 * in a card design that mixes trial and non-trial courses.
 */
class LD_Trial_Info_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_trial_info';
    }

    public function get_title()
    {
        return __('Trial Info', 'lms-elementor-dynamic-tags');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        echo esc_html(LearnDash::get_trial_string($course_id));
    }
}
