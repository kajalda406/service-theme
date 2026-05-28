<?php
/**
 * Register ACF Fields for Services CPT
 */

if ( function_exists( 'acf_add_local_field_group' ) ) :

    acf_add_local_field_group( array(
        'key'                   => 'group_services_details',
        'title'                 => 'Service Details',
        'fields'                => array(

            // Price Field
            array(
                'key'               => 'field_service_price',
                'label'             => 'Price',
                'name'              => 'service_price',
                'type'              => 'text',
                'instructions'      => 'Enter price (e.g. $99 or $99/hr)',
                'required'          => 0,
                'placeholder'       => '$0.00',
            ),

            // Duration Field
            array(
                'key'               => 'field_service_duration',
                'label'             => 'Duration',
                'name'              => 'service_duration',
                'type'              => 'text',
                'instructions'      => 'Enter duration (e.g. 2 hours, 30 mins)',
                'required'          => 0,
                'placeholder'       => 'e.g. 2 hours',
            ),

            // Custom Content Field (overrides default post content)
            array(
                'key'               => 'field_service_custom_content',
                'label'             => 'Custom Content',
                'name'              => 'service_custom_content',
                'type'              => 'wysiwyg',
                'instructions'      => 'If filled, this overrides the default post content on the listing page.',
                'required'          => 0,
                'tabs'              => 'all',
                'toolbar'           => 'full',
                'media_upload'      => 1,
            ),

        ),
        'location'              => array(
            array(
                array(
                    'param'     => 'post_type',
                    'operator'  => '==',
                    'value'     => 'services',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );

endif;
