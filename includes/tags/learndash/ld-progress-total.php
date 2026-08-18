<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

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
        return 'kbw_dt_progress_total';
    }

    public function get_title()
    {
        return __('Total Steps (Progress)', 'kibworks-dynamic-tags-for-learndash');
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

        /**
         * Logged-out visitors have no progress record, so the total comes from the
         * course itself. It has to be the same count LearnDash uses as the denominator
         * of its progress summary, otherwise the number would shift once the visitor
         * logs in.
         */
        if (!is_user_logged_in()) {
            echo (int) (
                function_exists('learndash_course_get_steps_count')
                    ? learndash_course_get_steps_count($course_id)
                    : LearnDash::get_step_count($course_id)
            );
            return;
        }

        $progress = LearnDash::get_progress($course_id, get_current_user_id());

        echo (int) $progress['total'];
    }
}
