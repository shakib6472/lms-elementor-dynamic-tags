<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Position of the current lesson/topic/quiz inside its course, 1-based.
 *
 * Pair it with "Total Steps (Navigable)" for a "Step 3 of 12" line - not with
 * "LD Total Steps", which follows LearnDash in leaving quizzes out of the count.
 */
class LD_Step_Number_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_step_number';
    }

    public function get_title()
    {
        return __('Step Number', 'kibworks-dynamic-tags-for-learndash');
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
        $step_id = $this->get_step_id();

        if (!$step_id) {
            return;
        }

        $index = LearnDash::get_step_index($this->get_course_id(), $step_id);

        if (!$index) {
            return;
        }

        echo (int) $index;
    }
}
