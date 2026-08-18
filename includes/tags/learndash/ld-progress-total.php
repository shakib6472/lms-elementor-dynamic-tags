<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Total steps as counted by LearnDash's own progress summary.
 *
 * Deliberately separate from "LD Total Steps": this one is guaranteed to be the
 * denominator that matches "Completed Steps", so "3 / 12" never goes inconsistent.
 */
class LD_Progress_Total_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_progress_total';
    }

    public function get_title()
    {
        return __('Total Steps (Progress)', 'lms-elementor-dynamic-tags');
    }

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

        if (!$course_id) {
            echo 0;
            return;
        }

        // Falls back to the plain step count for logged-out visitors, where
        // LearnDash has no progress record to report a total from.
        if (!is_user_logged_in()) {
            echo (int) LearnDash::get_step_count($course_id);
            return;
        }

        $progress = LearnDash::get_progress($course_id, get_current_user_id());

        echo (int) $progress['total'];
    }
}
