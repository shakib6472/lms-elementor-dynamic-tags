<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class LD_Total_Lesson_Tag extends Tag_Base {

    public function get_name() {
        return 'lms_ld_total_lesson'; 
    }

    public function get_title() {
        return __( 'LD Total Lessons', 'lms-elementor-dynamic-tags' ); 
    }

    public function get_group() {
        return 'lms-learndash'; 
    }

    public function render() {
        $course_id = get_the_ID(); 

        $total = LearnDash::get_total_lessons( $course_id );
        echo $total;
    }
}