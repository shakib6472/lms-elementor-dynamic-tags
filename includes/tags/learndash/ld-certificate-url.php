<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Certificate download URL for the current user.
 *
 * LearnDash returns an empty string unless the course is completed and a
 * certificate is attached, so an empty output is the normal "not earned yet"
 * state rather than an error.
 */
class LD_Certificate_URL_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_certificate_url';
    }

    public function get_title()
    {
        return __('Certificate Download URL', 'lms-elementor-dynamic-tags');
    }

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
        ];
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id || !is_user_logged_in()) {
            return;
        }

        $url = LearnDash::get_certificate_url($course_id, get_current_user_id());

        if ('' === $url) {
            return;
        }

        echo esc_url($url);
    }
}
