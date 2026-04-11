<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Total_Lessons_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_total_lessons';
    }

    public function get_title()
    {
        return __('LD Total Lessons', 'learndash-elementor-dynamic-tags');
    }

    public function get_group()
    {
        return 'lms-learndash';
    }

    public function render()
    {
        $course_id = get_the_ID(); 
        if (function_exists('learndash_get_course_steps')) {
            // $course_steps = learndash_get_course_steps($course_id, array('sfwd-lessons', 'sfwd-topic', 'sfwd-quiz')); 
            $course_steps = learndash_get_course_steps($course_id, array('sfwd-lessons')); 
           //count All
            $total = count($course_steps); 
            echo $total; 
        }
    }
}