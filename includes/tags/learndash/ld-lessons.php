<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class LD_Lessons_Tag extends Tag_Base {

    public function get_name() {
        return 'lms_ld_total_lessons'; // Unique ID
    }

    public function get_title() {
        return __( 'Total Lessons', 'lms-elementor-dynamic-tags' ); 
    }

    public function get_group() {
        return 'lms-learndash'; 
    }

    public function render() {
        $course_id = get_the_ID();
        
        if ( ! $course_id || get_post_type( $course_id ) !== 'sfwd-courses' ) {
            return;
        }

        // Call the new method we just created in Step 1
        $total_lessons = LearnDash::get_total_lessons( $course_id );
        echo esc_html( $total_lessons );
    }
}