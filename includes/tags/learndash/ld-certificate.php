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

    public function get_group()
    {
        return 'lms-learndash';
    }

    public function render()
    {
        $course_id = get_the_ID();
        $certificate = learndash_get_setting($course_id, 'certificate');
         /**
          * if have certificate then return 'Certificate',  otherwise return 'No Certificate'
          * This way, users can easily see whether a certificate is available for the course when using
          */

        if ($certificate) {
            echo __('Certificate Included', 'lms-elementor-dynamic-tags');
        } else {
            echo __('No Certificate', 'lms-elementor-dynamic-tags');
        }
    }
}