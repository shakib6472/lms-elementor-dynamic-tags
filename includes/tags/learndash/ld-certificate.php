<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Certificate_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_certificate';
    }

    public function get_title()
    {
        return __('Course Certificate', 'lms-elementor-dynamic-tags');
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
            echo esc_html__('Certificate Included', 'lms-elementor-dynamic-tags');
        } else {
            echo esc_html__('No Certificate', 'lms-elementor-dynamic-tags');
        }
    }
}
