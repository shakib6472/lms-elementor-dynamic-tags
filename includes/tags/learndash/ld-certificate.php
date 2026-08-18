<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Certificate_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_certificate';
    }

    public function get_title()
    {
        return __('Course Certificate', 'kibworks-dynamic-tags-for-learndash');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id || !function_exists('learndash_get_setting')) {
            return;
        }

        $certificate = learndash_get_setting($course_id, 'certificate');

        /**
         * Lets the design show at a glance whether the course awards a certificate.
         */
        if ($certificate) {
            echo esc_html__('Certificate Included', 'kibworks-dynamic-tags-for-learndash');
        } else {
            echo esc_html__('No Certificate', 'kibworks-dynamic-tags-for-learndash');
        }
    }
}
