<?php
namespace LMS_EDT;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Tag_Manager {

    public function __construct( $dynamic_tags ) {
        $this->register_groups( $dynamic_tags );
        $this->include_tag_files();
        $this->register_tags( $dynamic_tags );
    }

    private function register_groups( $dynamic_tags ) {
        if ( class_exists( 'SFWD_LMS' ) ) {
            $dynamic_tags->register_group( 'lms-learndash', [
                'title' => __( 'LearnDash LMS', 'lms-elementor-dynamic-tags' )
            ] );
        }

        if ( function_exists( 'tutor_lms' ) ) {
            $dynamic_tags->register_group( 'lms-tutorlms', [
                'title' => __( 'Tutor LMS', 'lms-elementor-dynamic-tags' )
            ] );
        }
    }

    private function include_tag_files() {
        /**
         * Include LearnDash integration and tags
         * We check for the LearnDash class to ensure the plugin is active before including these files
         * This prevents fatal errors if LearnDash is not installed or activated
         */
        if ( class_exists( 'SFWD_LMS' ) ) {
            require_once __DIR__ . '/integrations/class-learndash.php'; 

            /**
             * Here we include the individual tag files for LearnDash. Each file defines a specific tag, such as course price or total lessons.
             */
            require_once __DIR__ . '/tags/learndash/ld-price.php';
            require_once __DIR__ . '/tags/learndash/ld-lessons.php';
            require_once __DIR__ . '/tags/learndash/ld-certificate.php';
            require_once __DIR__ . '/tags/learndash/ld-first-lesson-url.php';
            require_once __DIR__ . '/tags/learndash/ld-btn-for-loop.php';
            require_once __DIR__ . '/tags/learndash/ld-purchase-button.php';
                require_once __DIR__ . '/tags/learndash/ld-total-lesson.php';


        }

        /**
         * Include Tutor LMS integration and tags
         * Similar to LearnDash, we check for the Tutor LMS function to ensure it's active before including these files
         * This way, we avoid any issues if Tutor LMS is not present on the site
         */
        if ( function_exists( 'tutor_lms' ) ) {
            require_once __DIR__ . '/integrations/class-tutorlms.php';

            /**
             * Here we include the individual tag files for Tutor LMS. Each file defines a specific tag, such as course price.
             */
            require_once __DIR__ . '/tags/tutorlms/tutor-price.php';
        }
    }

    private function register_tags( $dynamic_tags ) {
        // Register LearnDash tags
        if ( class_exists( 'SFWD_LMS' ) ) {
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Price_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Lessons_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Certificate_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_First_Lesson_URL_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Btn_For_Loop_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Purchase_button_Tag() );
            $dynamic_tags->register( new \LMS_EDT\Tags\LearnDash\LD_Total_Lesson_Tag() );

        }
        // Register Tutor LMS tags
        if ( function_exists( 'tutor_lms' ) ) {
            $dynamic_tags->register( new \LMS_EDT\Tags\TutorLMS\Tutor_Price_Tag() );
        }
    }
}