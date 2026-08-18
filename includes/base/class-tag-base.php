<?php
namespace Kibworks_Dynamic_Tags\Base;

use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class Tag_Base extends \Elementor\Core\DynamicTags\Tag {

    /**
     * Elementor's Controls_Stack skips init() entirely when it is constructed
     * with an empty $data array, which leaves data['settings'] as null and makes
     * any later get_settings() call fatal. Elementor itself always passes both
     * keys when rendering a tag, but the instances we create while registering
     * take no arguments - so normalise the data here.
     */
    public function __construct( array $data = [] ) {
        $data = array_merge( [ 'id' => 0, 'settings' => [] ], $data );

        parent::__construct( $data );
    }

    /**
     * All tags in this plugin live in the same panel group.
     */
    public function get_group() {
        return 'kibworks-learndash';
    }

    /**
     * Registering both TEXT and POST_META makes the tag available in plain text
     * controls as well as in the controls Elementor treats as meta fields, so the
     * tags are usable outside of a Loop Grid too.
     */
    public function get_categories() {
        return [
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
        ];
    }

    /**
     * Elementor already wraps this in a "Settings" section, so no section is opened here.
     */
    protected function register_controls() {
        $this->add_control(
            'lms_course_id',
            [
                'label'       => __( 'Course', 'kibworks-dynamic-tags-for-learndash' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'options'     => self::get_course_options(),
                'default'     => '',
                'description' => __( 'Leave empty to detect the course from the current page (loop item, course, lesson, topic or quiz).', 'kibworks-dynamic-tags-for-learndash' ),
            ]
        );
    }

    /**
     * Resolve which course this tag should render for.
     *
     * 1. An explicitly picked course wins - this is what makes the tags work on
     *    pages that have no course context at all (home page, landing pages, ...).
     * 2. Otherwise fall back to the current post, mapping lessons/topics/quizzes
     *    back to their parent course.
     */
    protected function get_course_id() {
        $selected = (int) $this->get_settings( 'lms_course_id' );

        if ( $selected > 0 ) {
            return $selected;
        }

        return LearnDash::resolve_course_id();
    }

    /**
     * The current post when it is a course step (lesson, topic or quiz), else 0.
     *
     * Step tags are inherently contextual - they describe "where am I in the
     * course", so unlike get_course_id() there is no manual override for them.
     */
    protected function get_step_id() {
        $post_id = (int) get_the_ID();

        if ( ! $post_id ) {
            return 0;
        }

        $step_types = [ 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz' ];

        return in_array( get_post_type( $post_id ), $step_types, true ) ? $post_id : 0;
    }

    /**
     * Course list for the picker. Only built in the admin/editor so the frontend
     * never pays for the query.
     */
    protected static function get_course_options() {
        static $options = null;

        if ( ! is_admin() ) {
            return [];
        }

        if ( null !== $options ) {
            return $options;
        }

        $options = [ '' => __( 'Current course (auto)', 'kibworks-dynamic-tags-for-learndash' ) ];

        $courses = get_posts(
            [
                'post_type'        => 'sfwd-courses',
                'post_status'      => 'publish',
                'posts_per_page'   => 200,
                'orderby'          => 'title',
                'order'            => 'ASC',
                'suppress_filters' => false,
            ]
        );

        foreach ( $courses as $course ) {
            $options[ $course->ID ] = $course->post_title;
        }

        return $options;
    }
}
