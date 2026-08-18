<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Short description for a course card.
 *
 * LearnDash keeps two of these - one in the Course Grid meta and one in the
 * course settings blob - and sites use whichever the theme happened to expose,
 * so the source is selectable with a sensible auto default.
 */
class LD_Short_Description_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_short_description';
    }

    public function get_title()
    {
        return __('Short Description', 'lms-elementor-dynamic-tags');
    }

    protected function register_controls()
    {
        parent::register_controls();

        $this->add_control(
            'lms_description_source',
            [
                'label'   => __('Source', 'lms-elementor-dynamic-tags'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'auto',
                'options' => [
                    'auto'     => __('Auto (Course Grid, then Course Settings)', 'lms-elementor-dynamic-tags'),
                    'grid'     => __('Course Grid only', 'lms-elementor-dynamic-tags'),
                    'settings' => __('Course Settings only', 'lms-elementor-dynamic-tags'),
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

        $source = (string) $this->get_settings('lms_description_source');

        $grid     = ('settings' === $source) ? '' : LearnDash::get_grid_field($course_id, 'short');
        $fallback = ('grid' === $source) ? '' : (string) LearnDash::get_setting($course_id, 'course_short_description');

        $value = '' !== $grid ? $grid : $fallback;

        echo wp_kses_post($value);
    }
}
