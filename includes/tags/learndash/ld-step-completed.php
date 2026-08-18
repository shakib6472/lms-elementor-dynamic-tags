<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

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
        return 'kbw_dt_step_completed';
    }

    public function get_title()
    {
        return __('Step Completed', 'kibworks-dynamic-tags-for-learndash');
    }

    protected function register_controls()
    {
        parent::register_controls();

        $this->add_control(
            'lms_step_output',
            [
                'label'       => __('Output', 'kibworks-dynamic-tags-for-learndash'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'label',
                'options'     => [
                    'label' => __('Label (Completed / Not Completed)', 'kibworks-dynamic-tags-for-learndash'),
                    'slug'  => __('Slug (completed / not_completed)', 'kibworks-dynamic-tags-for-learndash'),
                ],
                'description' => __('Use the slug when you want to drive CSS classes instead of showing text.', 'kibworks-dynamic-tags-for-learndash'),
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
            echo esc_html( $is_complete ? 'completed' : 'not_completed' );
            return;
        }

        echo $is_complete
            ? esc_html__('Completed', 'kibworks-dynamic-tags-for-learndash')
            : esc_html__('Not Completed', 'kibworks-dynamic-tags-for-learndash');
    }
}
