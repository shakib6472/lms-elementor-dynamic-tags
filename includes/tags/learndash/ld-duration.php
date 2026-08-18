<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Course Grid duration, stored by LearnDash as a number of seconds.
 */
class LD_Duration_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_duration';
    }

    public function get_title()
    {
        return __('Course Duration', 'lms-elementor-dynamic-tags');
    }

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::NUMBER_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
        ];
    }

    protected function register_controls()
    {
        parent::register_controls();

        $this->add_control(
            'lms_duration_format',
            [
                'label'   => __('Format', 'lms-elementor-dynamic-tags'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'hm',
                'options' => [
                    'hm'      => __('Hours + minutes (2h 30m)', 'lms-elementor-dynamic-tags'),
                    'hours'   => __('Whole hours (2)', 'lms-elementor-dynamic-tags'),
                    'minutes' => __('Total minutes (150)', 'lms-elementor-dynamic-tags'),
                    'seconds' => __('Raw seconds', 'lms-elementor-dynamic-tags'),
                ],
            ]
        );
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        $seconds = LearnDash::get_grid_field($course_id, 'duration');
        $format  = (string) $this->get_settings('lms_duration_format');

        echo esc_html(LearnDash::format_duration($seconds, $format));
    }
}
