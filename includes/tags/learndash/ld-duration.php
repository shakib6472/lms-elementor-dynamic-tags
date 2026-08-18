<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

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
        return 'kbw_dt_duration';
    }

    public function get_title()
    {
        return __('Course Duration', 'kibworks-dynamic-tags-for-learndash');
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
                'label'   => __('Format', 'kibworks-dynamic-tags-for-learndash'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'hm',
                'options' => [
                    'hm'      => __('Hours + minutes (2h 30m)', 'kibworks-dynamic-tags-for-learndash'),
                    'hours'   => __('Whole hours (2)', 'kibworks-dynamic-tags-for-learndash'),
                    'minutes' => __('Total minutes (150)', 'kibworks-dynamic-tags-for-learndash'),
                    'seconds' => __('Raw seconds', 'kibworks-dynamic-tags-for-learndash'),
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
