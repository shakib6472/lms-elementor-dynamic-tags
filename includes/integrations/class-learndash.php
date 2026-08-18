<?php
namespace Kibworks_Dynamic_Tags\Integrations;

if (!defined('ABSPATH')) {
    exit;
}

class LearnDash
{

    /**
     * Prefix LearnDash uses inside the `_sfwd-courses` meta blob.
     */
    const SETTING_PREFIX = 'sfwd-courses_';

    /**
     * Per-request caches. A Loop Grid renders the same course through several
     * tags at once, and every one of them used to re-query LearnDash.
     */
    protected static $steps_cache = [];
    protected static $progress_cache = [];
    protected static $ordered_steps_cache = [];

    /**
     * Map the current post to a course id.
     *
     * Courses map to themselves; lessons, topics and quizzes map to their parent
     * course. Anything else (a normal page, the blog index, ...) returns 0 so the
     * caller can bail out instead of rendering garbage.
     */
    public static function resolve_course_id($post_id = 0)
    {
        $post_id = $post_id ? (int) $post_id : (int) get_the_ID();

        if (!$post_id) {
            return 0;
        }

        if (get_post_type($post_id) === 'sfwd-courses') {
            return $post_id;
        }

        if (function_exists('learndash_get_course_id')) {
            return (int) learndash_get_course_id($post_id);
        }

        return 0;
    }

    public static function get_price_type($course_id)
    {
        if (!function_exists('learndash_get_setting')) {
            return '';
        }

        return (string) learndash_get_setting($course_id, 'course_price_type');
    }

    /**
     * Course steps, optionally filtered by post type, memoized per request.
     *
     * @param array $types e.g. ['sfwd-lessons']. Leave empty to use LearnDash's
     *                     own default, which is lessons + topics (not quizzes).
     *                     Passing an empty array through to LearnDash would
     *                     return nothing at all, so the argument is dropped.
     */
    public static function get_course_steps($course_id, $types = [])
    {
        $cache_key = $course_id . '|' . implode(',', (array) $types);

        if (isset(self::$steps_cache[$cache_key])) {
            return self::$steps_cache[$cache_key];
        }

        if (!$course_id || !function_exists('learndash_get_course_steps')) {
            return self::$steps_cache[$cache_key] = [];
        }

        $steps = empty($types)
            ? learndash_get_course_steps($course_id)
            : learndash_get_course_steps($course_id, $types);

        return self::$steps_cache[$cache_key] = is_array($steps) ? $steps : [];
    }

    public static function get_step_count($course_id, $types = [])
    {
        return count(self::get_course_steps($course_id, $types));
    }

    /**
     * A user's progress summary for a course.
     *
     * @return array {completed: int, total: int, status: string}
     *               status is one of not_started|in_progress|completed.
     */
    public static function get_progress($course_id, $user_id)
    {
        $defaults = ['completed' => 0, 'total' => 0, 'status' => 'not_started'];

        if (!$course_id || !$user_id || !function_exists('learndash_user_get_course_progress')) {
            return $defaults;
        }

        $cache_key = $course_id . '|' . $user_id;

        if (isset(self::$progress_cache[$cache_key])) {
            return self::$progress_cache[$cache_key];
        }

        $summary = learndash_user_get_course_progress($user_id, $course_id, 'summary');

        if (!is_array($summary)) {
            $summary = [];
        }

        return self::$progress_cache[$cache_key] = wp_parse_args($summary, $defaults);
    }

    /**
     * Completion percentage, 0-100.
     */
    public static function get_progress_percentage($course_id, $user_id)
    {
        $progress = self::get_progress($course_id, $user_id);

        if (empty($progress['total'])) {
            return 0;
        }

        return (int) round(($progress['completed'] / $progress['total']) * 100);
    }

    public static function get_status_label($status)
    {
        switch ($status) {
            case 'completed':
                return __('Completed', 'kibworks-dynamic-tags-for-learndash');
            case 'in_progress':
                return __('In Progress', 'kibworks-dynamic-tags-for-learndash');
            default:
                return __('Not Started', 'kibworks-dynamic-tags-for-learndash');
        }
    }

    /**
     * Certificate download URL. LearnDash returns '' unless the course is
     * completed and a certificate is attached, so an empty string is expected.
     */
    public static function get_certificate_url($course_id, $user_id)
    {
        if (!$course_id || !$user_id || !function_exists('learndash_get_course_certificate_link')) {
            return '';
        }

        return (string) learndash_get_course_certificate_link($course_id, $user_id);
    }

    /**
     * Setting keys available inside the `_sfwd-courses` meta blob.
     *
     * A curated baseline (so the picker is never empty on a fresh site) merged
     * with whatever the site's own courses actually store, since the key set
     * varies between LearnDash versions and add-ons.
     */
    public static function get_setting_keys()
    {
        static $keys = null;

        if (null !== $keys) {
            return $keys;
        }

        $keys = [
            'course_short_description',
            'course_price_type',
            'course_price',
            'course_trial_price',
            'course_trial_duration_p1',
            'course_trial_duration_t1',
            'course_price_billing_p3',
            'course_price_billing_t3',
            'course_no_of_cycles',
            'custom_button_url',
            'course_price_type_paynow_enrollment_url',
            'course_price_type_subscribe_enrollment_url',
            'course_materials_enabled',
            'course_materials',
            'course_completion_page',
            'certificate',
            'course_points_enabled',
            'course_points',
            'course_points_access',
            'course_start_date',
            'course_end_date',
            'course_seats_limit',
            'course_prerequisite_enabled',
            'course_prerequisite',
            'course_prerequisite_compare',
            'requirements_for_enrollment',
            'expire_access',
            'expire_access_days',
            'expire_access_delete_progress',
            'course_disable_lesson_progression',
            'course_disable_content_table',
            'show_reviews',
            'exam_challenge',
        ];

        // Union with the keys this site's own courses carry.
        $courses = get_posts(
            [
                'post_type'        => 'sfwd-courses',
                'post_status'      => 'any',
                'posts_per_page'   => 10,
                'orderby'          => 'modified',
                'order'            => 'DESC',
                'suppress_filters' => false,
                'fields'           => 'ids',
            ]
        );

        foreach ($courses as $course_id) {
            $meta = get_post_meta($course_id, '_sfwd-courses', true);

            if (!is_array($meta)) {
                continue;
            }

            foreach (array_keys($meta) as $meta_key) {
                if (strpos((string) $meta_key, self::SETTING_PREFIX) !== 0) {
                    continue;
                }

                $setting = substr($meta_key, strlen(self::SETTING_PREFIX));

                if ('' !== $setting) {
                    $keys[] = $setting;
                }
            }
        }

        $keys = array_values(array_unique($keys));
        sort($keys);

        return $keys;
    }

    /**
     * Course Grid stores its fields as standalone meta keys rather than inside
     * the `_sfwd-courses` blob, so they need their own accessor.
     *
     * @param string $field short|duration|video_enabled|video|button_text|ribbon
     */
    public static function get_grid_field($course_id, $field)
    {
        $map = [
            'short'         => '_learndash_course_grid_short_description',
            'duration'      => '_learndash_course_grid_duration',
            'video_enabled' => '_learndash_course_grid_enable_video_preview',
            'video'         => '_learndash_course_grid_video_embed_code',
            'button_text'   => '_learndash_course_grid_custom_button_text',
            'ribbon'        => '_learndash_course_grid_custom_ribbon_text',
        ];

        if (!$course_id || !isset($map[$field])) {
            return '';
        }

        $value = get_post_meta($course_id, $map[$field], true);

        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * Course Grid saves the duration in seconds.
     *
     * @param string $format hm|hours|minutes|seconds
     */
    public static function format_duration($seconds, $format = 'hm')
    {
        $seconds = (int) $seconds;

        if ($seconds <= 0) {
            return '';
        }

        switch ($format) {
            case 'hours':
                return (string) (int) floor($seconds / HOUR_IN_SECONDS);

            case 'minutes':
                return (string) (int) floor($seconds / MINUTE_IN_SECONDS);

            case 'seconds':
                return (string) $seconds;

            default:
                $hours   = (int) floor($seconds / HOUR_IN_SECONDS);
                $minutes = (int) floor(($seconds % HOUR_IN_SECONDS) / MINUTE_IN_SECONDS);

                if ($hours && $minutes) {
                    /* translators: 1: hours, 2: minutes. */
                    return sprintf(__('%1$dh %2$dm', 'kibworks-dynamic-tags-for-learndash'), $hours, $minutes);
                }

                if ($hours) {
                    /* translators: %d: hours. */
                    return sprintf(__('%dh', 'kibworks-dynamic-tags-for-learndash'), $hours);
                }

                /* translators: %d: minutes. */
                return sprintf(__('%dm', 'kibworks-dynamic-tags-for-learndash'), $minutes);
        }
    }

    /**
     * Normalised pricing details.
     *
     * learndash_get_course_price() already resolves per-user coupon prices and
     * returns localised billing labels, so it is preferred over reading the meta.
     */
    public static function get_price_details($course_id)
    {
        if (!$course_id || !function_exists('learndash_get_course_price')) {
            return [];
        }

        $details = learndash_get_course_price($course_id);

        return is_array($details) ? $details : [];
    }

    /**
     * Render a price value as a display string.
     *
     * learndash_get_course_price() does not return a stable type for `price`: normally it
     * is the string the admin typed, but once a coupon is attached to the course for the
     * current user LearnDash replaces it with a float. Printing that raw would drop the
     * currency symbol for the whole life of the coupon transient, so it goes through
     * LearnDash's own formatter whenever that is available.
     *
     * @param mixed $price Raw price value.
     * @return string
     */
    public static function format_price($price)
    {
        if (!is_scalar($price) || '' === $price) {
            return '';
        }

        /**
         * Safe for values that are already formatted: LearnDash returns non-numeric
         * input untouched, so an admin-typed "$15" passes straight through and only a
         * bare number picks up the currency symbol.
         */
        if (function_exists('learndash_get_price_formatted')) {
            return (string) learndash_get_price_formatted($price);
        }

        return (string) $price;
    }

    /**
     * A human readable price line, e.g. "$15 / month" or "$99 every 3 months".
     */
    public static function get_price_string($course_id)
    {
        $details = self::get_price_details($course_id);

        if (empty($details)) {
            return '';
        }

        $type  = isset($details['type']) ? (string) $details['type'] : '';
        $price = self::format_price($details['price'] ?? '');

        if ('open' === $type) {
            return __('Open', 'kibworks-dynamic-tags-for-learndash');
        }

        if ('free' === $type) {
            return __('Free', 'kibworks-dynamic-tags-for-learndash');
        }

        /**
         * paynow / closed / anything else: show the price as entered. A closed
         * course with no price renders empty on purpose - it is not free, it is
         * simply not purchasable here.
         */
        if ('subscribe' !== $type) {
            return $price;
        }

        $interval  = isset($details['interval']) ? (int) $details['interval'] : 0;
        $frequency = isset($details['frequency']) ? (string) $details['frequency'] : '';

        if (!$frequency) {
            return $price;
        }

        // "every month" reads better than "every 1 month".
        if ($interval > 1) {
            /* translators: 1: price, 2: interval count, 3: period label (months). */
            return sprintf(__('%1$s every %2$d %3$s', 'kibworks-dynamic-tags-for-learndash'), $price, $interval, $frequency);
        }

        /* translators: 1: price, 2: period label (month). */
        return sprintf(__('%1$s / %2$s', 'kibworks-dynamic-tags-for-learndash'), $price, $frequency);
    }

    /**
     * Trial line for subscription courses, e.g. "7 days free trial".
     * Empty when the course has no trial configured.
     */
    public static function get_trial_string($course_id)
    {
        $details = self::get_price_details($course_id);

        $interval = isset($details['trial_interval']) ? (int) $details['trial_interval'] : 0;

        if ($interval <= 0) {
            return '';
        }

        $frequency   = isset($details['trial_frequency']) ? (string) $details['trial_frequency'] : '';
        $trial_price = trim(self::format_price($details['trial_price'] ?? ''));

        if ('' === $frequency) {
            return '';
        }

        $is_free = ('' === $trial_price || 0.0 === (float) preg_replace('/[^0-9.]/', '', $trial_price));

        if ($is_free) {
            /* translators: 1: interval count, 2: period label (days). */
            return sprintf(__('%1$d %2$s free trial', 'kibworks-dynamic-tags-for-learndash'), $interval, $frequency);
        }

        /* translators: 1: trial price, 2: interval count, 3: period label (days). */
        return sprintf(__('%1$s for %2$d %3$s', 'kibworks-dynamic-tags-for-learndash'), $trial_price, $interval, $frequency);
    }

    /**
     * Read a single setting out of the `_sfwd-courses` blob.
     * Goes through learndash_get_setting() so LearnDash's own normalisation of
     * the billing/trial fields is applied.
     */
    public static function get_setting($course_id, $setting)
    {
        if (!$course_id || '' === $setting || !function_exists('learndash_get_setting')) {
            return '';
        }

        $value = learndash_get_setting($course_id, $setting);

        return null === $value ? '' : $value;
    }

    /**
     * Every step of a course as a flat list, in real navigation order.
     *
     * learndash_get_course_steps() groups its result by post type (all lessons,
     * then all topics, then all quizzes), which is not the order a learner moves
     * through the course. The `ld_course_steps` meta keeps the builder hierarchy
     * with the ordering intact, so the flat list is derived from that and only
     * falls back to the grouped list when the hierarchy is unavailable.
     */
    public static function get_ordered_steps($course_id)
    {
        if (!$course_id) {
            return [];
        }

        if (isset(self::$ordered_steps_cache[$course_id])) {
            return self::$ordered_steps_cache[$course_id];
        }

        $steps = [];

        /**
         * LearnDash's own linear step list is the most reliable source: it rebuilds the
         * hierarchy in memory, so it stays correct even on sites where Course Builder is
         * switched off and the `ld_course_steps` meta has been deleted.
         */
        if (function_exists('learndash_course_get_linear_step_ids')) {
            $steps = learndash_course_get_linear_step_ids((int) $course_id);
            $steps = is_array($steps) ? array_map('intval', $steps) : [];
        }

        // Older LearnDash versions: walk the stored Course Builder hierarchy instead.
        if (empty($steps)) {
            $meta      = get_post_meta($course_id, 'ld_course_steps', true);
            $hierarchy = isset($meta['steps']['h']) && is_array($meta['steps']['h']) ? $meta['steps']['h'] : [];

            self::flatten_steps($hierarchy, $steps);
        }

        // Last resort. Grouped by post type rather than course order, so only used
        // when nothing better is available.
        if (empty($steps)) {
            $steps = self::get_course_steps($course_id, ['sfwd-lessons', 'sfwd-topic', 'sfwd-quiz']);
        }

        return self::$ordered_steps_cache[$course_id] = $steps;
    }

    /**
     * Walk the builder hierarchy depth first. Each level is keyed by post type
     * ('sfwd-topic' before 'sfwd-quiz', for instance) and each of those holds
     * step_id => children, both in the order the course builder saved them.
     */
    protected static function flatten_steps(array $nodes, array &$steps)
    {
        foreach ($nodes as $children_by_id) {
            if (!is_array($children_by_id)) {
                continue;
            }

            foreach ($children_by_id as $step_id => $children) {
                $steps[] = (int) $step_id;

                if (is_array($children)) {
                    self::flatten_steps($children, $steps);
                }
            }
        }
    }

    /**
     * Number of navigable steps, i.e. the denominator that matches
     * get_step_index(). This is larger than LearnDash's own step count, which
     * counts lessons and topics but not quizzes.
     */
    public static function get_ordered_step_count($course_id)
    {
        return count(self::get_ordered_steps($course_id));
    }

    /**
     * 1-based position of a step within its course, or 0 when not found.
     */
    public static function get_step_index($course_id, $step_id)
    {
        if (!$course_id || !$step_id) {
            return 0;
        }

        $position = array_search((int) $step_id, self::get_ordered_steps($course_id), true);

        return false === $position ? 0 : $position + 1;
    }

    /**
     * Permalink of the step before/after the given one.
     *
     * @param int $offset -1 for the previous step, 1 for the next one.
     */
    public static function get_adjacent_step_url($course_id, $step_id, $offset)
    {
        if (!function_exists('learndash_get_step_permalink')) {
            return '';
        }

        $steps    = self::get_ordered_steps($course_id);
        $position = array_search((int) $step_id, $steps, true);

        if (false === $position) {
            return '';
        }

        $target = $position + $offset;

        if ($target < 0 || !isset($steps[$target])) {
            return '';
        }

        return (string) learndash_get_step_permalink($steps[$target], $course_id);
    }

    /**
     * Permalink of the first step the user has not completed yet.
     * Returns '' when the course is finished or the data is unavailable.
     */
    public static function get_resume_step_url($course_id, $user_id)
    {
        if (!function_exists('learndash_get_step_permalink')) {
            return '';
        }

        // Ordered, so "first incomplete" means the same thing it does to the learner.
        $steps = self::get_ordered_steps($course_id);

        if (empty($steps)) {
            return '';
        }

        foreach ($steps as $step_id) {
            $is_complete = false;

            if (function_exists('learndash_user_progress_is_step_complete')) {
                $is_complete = learndash_user_progress_is_step_complete($user_id, $course_id, $step_id);
            }

            // First incomplete step = resume point.
            if (!$is_complete) {
                return (string) learndash_get_step_permalink($step_id, $course_id);
            }
        }

        return '';
    }

    public static function user_has_access($course_id, $user_id)
    {
        if (!$user_id || !function_exists('sfwd_lms_has_access')) {
            return false;
        }

        return (bool) sfwd_lms_has_access($course_id, $user_id);
    }

    /**
     * Where a user without access should be sent.
     *
     * free / open   -> the course page, where LearnDash renders its own
     *                  enrollment button and handles the enrollment itself
     * paid / closed -> the course's custom button URL, falling back to the course page
     */
    public static function get_purchase_url($course_id)
    {
        $price_type = self::get_price_type($course_id);

        /**
         * A course whose meta carries no price type at all (imported or created
         * programmatically) must be treated the way LearnDash treats it, otherwise the
         * price tag would say "Free" while this tag sent the visitor to a checkout URL.
         */
        if ('' === $price_type && defined('LEARNDASH_DEFAULT_COURSE_PRICE_TYPE')) {
            $price_type = LEARNDASH_DEFAULT_COURSE_PRICE_TYPE;
        }

        if (in_array($price_type, ['free', 'open'], true)) {
            return get_permalink($course_id);
        }

        $purchase_url = '';

        if (function_exists('learndash_get_setting')) {
            $purchase_url = learndash_get_setting($course_id, 'custom_button_url');
        }

        return !empty($purchase_url) ? $purchase_url : get_permalink($course_id);
    }
}
