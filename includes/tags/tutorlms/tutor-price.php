<?php
namespace LMS_EDT\Tags\TutorLMS;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\TutorLMS;

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class Tutor_Price_Tag extends Tag_Base {

    public function get_name() {
        return 'lms_tutor_price';
    }

    public function get_title() {
        return __( 'Course Price', 'lms-elementor-dynamic-tags' );
    }

    public function get_group() {
        return 'lms-tutorlms';
    }

    public function render() {
        $course_id = get_the_ID();
        
        if ( ! $course_id || get_post_type( $course_id ) !== 'courses' ) { 
            return;
        }

        $price = TutorLMS::get_price( $course_id );
        echo wp_kses_post( $price );
    }
}