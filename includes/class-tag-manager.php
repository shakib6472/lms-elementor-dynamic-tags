<?php
namespace LMS_EDT;

if (!defined('ABSPATH')) {
    exit;
}

class Tag_Manager
{

    public function __construct($dynamic_tags)
    {
        $this->register_groups($dynamic_tags);
        $this->include_tag_files();
        $this->register_tags($dynamic_tags);
    }

    private function register_groups($dynamic_tags)
    {
        if (class_exists('SFWD_LMS')) {
            $dynamic_tags->register_group('lms-learndash', [
                'title' => __('LearnDash LMS', 'lms-elementor-dynamic-tags')
            ]);
        }
    }

    private function include_tag_files()
    {
        /**
         * Include LearnDash integration and tags
         * We check for the LearnDash class to ensure the plugin is active before including these files
         * This prevents fatal errors if LearnDash is not installed or activated
         */
        if (class_exists('SFWD_LMS')) {
            require_once __DIR__ . '/integrations/class-learndash.php';

            /**
             * Here we include the individual tag files for LearnDash. Each file defines a specific tag, such as course price or total lessons.
             */
            require_once __DIR__ . '/tags/learndash/ld-price.php';
            require_once __DIR__ . '/tags/learndash/ld-certificate.php';
            require_once __DIR__ . '/tags/learndash/ld-first-lesson-url.php';
            require_once __DIR__ . '/tags/learndash/ld-btn-for-loop.php';
            require_once __DIR__ . '/tags/learndash/ld-purchase-button.php';

            /**
             * Totals
             */
            require_once __DIR__ . '/tags/learndash/ld-total-steps.php';
            require_once __DIR__ . '/tags/learndash/ld-total-lessons.php';
            require_once __DIR__ . '/tags/learndash/ld-total-topics.php';
            require_once __DIR__ . '/tags/learndash/ld-total-quiz.php';


        }

    }

    private function register_tags($dynamic_tags)
    {
        // Register LearnDash tags
        if (class_exists('SFWD_LMS')) {
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Price_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Certificate_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_First_Lesson_URL_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Btn_For_Loop_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Purchase_button_Tag());
            /**
             * Totals
             */
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Total_Step_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Total_Lessons_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Total_Topics_Tag());
            $dynamic_tags->register(new \LMS_EDT\Tags\LearnDash\LD_Total_Quiz_Tag());

        }

    }
}