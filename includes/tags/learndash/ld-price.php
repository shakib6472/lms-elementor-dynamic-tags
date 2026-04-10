<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class LD_Price_Tag extends Tag_Base {

    public function get_name() {
        return 'lms_ld_price'; 
    }

    public function get_title() {
        return __( 'LD Course Price', 'lms-elementor-dynamic-tags' ); 
    }

    public function get_group() {
        return 'lms-learndash'; 
    }

    public function render() {
        $course_id = get_the_ID(); 

        $price = LearnDash::get_price( $course_id );
        echo wp_kses_post( $price );
    }
}