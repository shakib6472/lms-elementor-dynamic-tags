<?php
namespace LMS_EDT\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TutorLMS {

    public static function get_price( $course_id ) {
        if ( ! function_exists( 'tutor_utils' ) ) {
            return '';
        }

        $price_html = tutor_utils()->get_course_price( $course_id );
        return strip_tags( $price_html );
    }
}