<?php
namespace Kibworks_Dynamic_Tags;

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
            $dynamic_tags->register_group('kibworks-learndash', [
                'title' => __('LearnDash LMS', 'kibworks-dynamic-tags-for-learndash')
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

            /**
             * Generic accessor for everything stored in the `_sfwd-courses` meta blob.
             */
            require_once __DIR__ . '/tags/learndash/ld-course-setting.php';

            /**
             * Per-user progress
             */
            require_once __DIR__ . '/tags/learndash/ld-progress-percentage.php';
            require_once __DIR__ . '/tags/learndash/ld-progress-completed.php';
            require_once __DIR__ . '/tags/learndash/ld-progress-total.php';
            require_once __DIR__ . '/tags/learndash/ld-course-status.php';
            require_once __DIR__ . '/tags/learndash/ld-certificate-url.php';

            /**
             * Course Grid fields
             */
            require_once __DIR__ . '/tags/learndash/ld-duration.php';
            require_once __DIR__ . '/tags/learndash/ld-ribbon-text.php';
            require_once __DIR__ . '/tags/learndash/ld-custom-button-text.php';
            require_once __DIR__ . '/tags/learndash/ld-short-description.php';

            /**
             * Pricing
             */
            require_once __DIR__ . '/tags/learndash/ld-trial-info.php';

            /**
             * Lesson / topic / quiz level
             */
            require_once __DIR__ . '/tags/learndash/ld-total-steps-navigable.php';
            require_once __DIR__ . '/tags/learndash/ld-step-number.php';
            require_once __DIR__ . '/tags/learndash/ld-next-step-url.php';
            require_once __DIR__ . '/tags/learndash/ld-previous-step-url.php';
            require_once __DIR__ . '/tags/learndash/ld-parent-course-title.php';
            require_once __DIR__ . '/tags/learndash/ld-parent-course-url.php';
            require_once __DIR__ . '/tags/learndash/ld-step-completed.php';
        }

    }

    private function register_tags($dynamic_tags)
    {
        // Register LearnDash tags
        if (class_exists('SFWD_LMS')) {
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Price_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Certificate_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_First_Lesson_URL_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Btn_For_Loop_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Purchase_button_Tag());
            /**
             * Totals
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Total_Step_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Total_Lessons_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Total_Topics_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Total_Quiz_Tag());

            /**
             * Generic course setting accessor
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Course_Setting_Tag());

            /**
             * Per-user progress
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Progress_Percentage_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Progress_Completed_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Progress_Total_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Course_Status_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Certificate_URL_Tag());

            /**
             * Course Grid fields
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Duration_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Ribbon_Text_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Custom_Button_Text_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Short_Description_Tag());

            /**
             * Pricing
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Trial_Info_Tag());

            /**
             * Lesson / topic / quiz level
             */
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Total_Steps_Navigable_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Step_Number_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Next_Step_URL_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Previous_Step_URL_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Parent_Course_Title_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Parent_Course_URL_Tag());
            $dynamic_tags->register(new \Kibworks_Dynamic_Tags\Tags\LearnDash\LD_Step_Completed_Tag());
        }

    }
}