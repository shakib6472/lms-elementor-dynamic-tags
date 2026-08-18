<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Whether the current user has completed the current lesson/topic/quiz.
 */
class LD_Step_Completed_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_step_completed';
    }

    public function get_title()
    {
        return __('Step Completed', 'lms-elementor-dynamic-tags');
    }

    protected function register_controls()
    {
        parent::register_controls();

        $this->add_control(
            'lms_step_output',
            [
                'label'       => __('Output', 'lms-elementor-dynamic-tags'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'label',
                'options'     => [
                    'label' => __('Label (Completed / Not Completed)', 'lms-elementor-dynamic-tags'),
                    'slug'  => __('Slug (completed / not_completed)', 'lms-elementor-dynamic-tags'),
                ],
                'description' => __('Use the slug when you want to drive CSS classes instead of showing text.', 'lms-elementor-dynamic-tags'),
            ]
        );
    }

    public function render()
    {
        $step_id   = $this->get_step_id();
        $course_id = $this->get_course_id();

        if (!$step_id || !$course_id) {
            return;
        }

        $is_complete = false;

        if (is_user_logged_in() && function_exists('learndash_user_progress_is_step_complete')) {
            $is_complete = (bool) learndash_user_progress_is_step_complete(get_current_user_id(), $course_id, $step_id);
        }

        if ('slug' === (string) $this->get_settings('lms_step_output')) {
            echo $is_complete ? 'completed' : 'not_completed';
            return;
        }

        echo $is_complete
            ? esc_html__('Completed', 'lms-elementor-dynamic-tags')
            : esc_html__('Not Completed', 'lms-elementor-dynamic-tags');
    }
}
