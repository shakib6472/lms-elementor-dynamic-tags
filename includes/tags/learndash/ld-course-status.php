<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Course_Status_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_course_status';
    }

    public function get_title()
    {
        return __('Course Status', 'kibworks-dynamic-tags-for-learndash');
    }

    protected function register_controls()
    {
        parent::register_controls();

        $this->add_control(
            'lms_status_output',
            [
                'label'       => __('Output', 'kibworks-dynamic-tags-for-learndash'),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'label',
                'options'     => [
                    'label' => __('Label (Not Started / In Progress / Completed)', 'kibworks-dynamic-tags-for-learndash'),
                    'slug'  => __('Slug (not_started / in_progress / completed)', 'kibworks-dynamic-tags-for-learndash'),
                ],
                'description' => __('Use the slug when you want to drive CSS classes instead of showing text.', 'kibworks-dynamic-tags-for-learndash'),
            ]
        );
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        $status = 'not_started';

        if (is_user_logged_in()) {
            $progress = LearnDash::get_progress($course_id, get_current_user_id());
            $status   = (string) $progress['status'];
        }

        if ('slug' === (string) $this->get_settings('lms_status_output')) {
            echo esc_html($status);
            return;
        }

        echo esc_html(LearnDash::get_status_label($status));
    }
}
