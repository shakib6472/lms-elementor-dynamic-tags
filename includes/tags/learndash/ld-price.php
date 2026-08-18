<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Course price, including subscription terms when the course has them.
 *
 * Goes through learndash_get_course_price(), so per-user coupon prices and
 * localised billing labels come from LearnDash rather than being guessed.
 */
class LD_Price_Tag extends Tag_Base {

    public function get_name() {
        return 'lms_ld_price';
    }

    public function get_title() {
        return __( 'LD Course Price', 'lms-elementor-dynamic-tags' );
    }

    public function render() {
        $course_id = $this->get_course_id();

        if ( ! $course_id ) {
            return;
        }

        echo esc_html( LearnDash::get_price_string( $course_id ) );
    }
}
