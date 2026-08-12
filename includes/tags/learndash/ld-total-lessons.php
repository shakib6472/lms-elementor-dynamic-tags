<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Total_Lessons_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_total_lessons';
    }

    public function get_title()
    {
        return __('LD Total Lessons', 'lms-elementor-dynamic-tags');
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

        echo (int) LearnDash::get_step_count($course_id, ['sfwd-lessons']);
    }
}
