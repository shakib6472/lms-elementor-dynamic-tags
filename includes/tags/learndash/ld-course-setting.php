<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generic access to any key inside the `_sfwd-courses` meta blob.
 *
 * LearnDash stores 40+ course settings in that one array, so a dedicated tag
 * class per field would not scale. This tag exposes the whole set through a
 * picker instead; dedicated classes are reserved for fields that need real
 * formatting logic (price, progress, ...).
 */
class LD_Course_Setting_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_course_setting';
    }

    public function get_title()
    {
        return __('LD Course Setting', 'kibworks-dynamic-tags-for-learndash');
    }

    public function get_categories()
    {
        return [
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::NUMBER_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
        ];
    }

    protected function register_controls()
    {
        // Keeps the inherited "Course" picker.
        parent::register_controls();

        $this->add_control(
            'lms_setting_key',
            [
                'label'   => __('Setting', 'kibworks-dynamic-tags-for-learndash'),
                'type'    => \Elementor\Controls_Manager::SELECT2,
                'options' => self::get_setting_options(),
                'default' => '',
            ]
        );

        $this->add_control(
            'lms_setting_format',
            [
                'label'   => __('Format', 'kibworks-dynamic-tags-for-learndash'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'raw',
                'options' => [
                    'raw'    => __('Raw value', 'kibworks-dynamic-tags-for-learndash'),
                    'number' => __('Number', 'kibworks-dynamic-tags-for-learndash'),
                    'yes_no' => __('Yes / No', 'kibworks-dynamic-tags-for-learndash'),
                    'date'   => __('Date', 'kibworks-dynamic-tags-for-learndash'),
                    'url'    => __('URL', 'kibworks-dynamic-tags-for-learndash'),
                ],
            ]
        );
    }

    public function render()
    {
        $course_id   = $this->get_course_id();
        $setting_key = (string) $this->get_settings('lms_setting_key');

        if (!$course_id || '' === $setting_key) {
            return;
        }

        $value = LearnDash::get_setting($course_id, $setting_key);

        // Some settings (prerequisites, for example) hold arrays of IDs.
        if (is_array($value)) {
            $value = implode(', ', array_filter(array_map('strval', $value)));
        }

        $format = (string) $this->get_settings('lms_setting_format');

        // An empty value is still meaningful here - it means "No".
        if ('yes_no' === $format) {
            echo empty($value)
                ? esc_html__('No', 'kibworks-dynamic-tags-for-learndash')
                : esc_html__('Yes', 'kibworks-dynamic-tags-for-learndash');
            return;
        }

        if ('' === $value || null === $value) {
            return;
        }

        switch ($format) {
            case 'number':
                echo (int) $value;
                break;

            case 'date':
                $timestamp = is_numeric($value) ? (int) $value : strtotime((string) $value);

                if ($timestamp) {
                    echo esc_html(date_i18n(get_option('date_format'), $timestamp));
                }
                break;

            case 'url':
                echo esc_url((string) $value);
                break;

            default:
                echo wp_kses_post((string) $value);
        }
    }

    /**
     * Only built in the admin/editor - the frontend never needs the list.
     */
    protected static function get_setting_options()
    {
        if (!is_admin()) {
            return [];
        }

        $options = ['' => __('- Select -', 'kibworks-dynamic-tags-for-learndash')];

        foreach (LearnDash::get_setting_keys() as $key) {
            // course_price_type -> "Course Price Type"
            $options[$key] = ucwords(str_replace('_', ' ', $key));
        }

        return $options;
    }
}
