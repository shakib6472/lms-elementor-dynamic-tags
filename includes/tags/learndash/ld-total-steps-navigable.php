<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Count of every step a learner can navigate to, quizzes included.
 *
 * This is the denominator that matches "Step Number". LearnDash's own step
 * count ("LD Total Steps") excludes quizzes, so pairing Step Number with that
 * one can read "Step 6 of 5" on a course whose last step follows a quiz.
 */
class LD_Total_Steps_Navigable_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_total_steps_navigable';
    }

    public function get_title()
    {
        return __('Total Steps (Navigable)', 'kibworks-dynamic-tags-for-learndash');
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
            return;
        }

        echo (int) LearnDash::get_ordered_step_count($course_id);
    }
}
