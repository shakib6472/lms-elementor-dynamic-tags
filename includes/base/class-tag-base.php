<?php
namespace LMS_EDT\Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class Tag_Base extends \Elementor\Core\DynamicTags\Tag {

    public function get_categories() {
        return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ];
    }

    abstract public function get_group();
}