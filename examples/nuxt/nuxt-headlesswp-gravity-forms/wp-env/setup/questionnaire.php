<?php
/**
 * Creates the Questionnaire form (ID 1) that the Nuxt app renders.
 *
 * Run with: wp eval-file /var/www/html/setup/questionnaire.php
 */

if ( ! defined( 'WP_CLI' ) || ! class_exists( 'GFAPI' ) ) {
	return;
}

if ( GFAPI::form_id_exists( 1 ) ) {
	WP_CLI::log( 'Questionnaire form already exists.' );
	return;
}

$choices = static function ( array $labels ): array {
	return array_map(
		static fn ( $label ) => array( 'text' => $label, 'value' => $label ),
		$labels
	);
};

$form = array(
	'title'          => 'Questionnaire',
	'labelPlacement' => 'top_label',
	'button'         => array( 'type' => 'text', 'text' => 'Submit' ),
	'confirmations'  => array(
		array(
			'id'        => wp_generate_uuid4(),
			'name'      => 'Default Confirmation',
			'isDefault' => true,
			'type'      => 'message',
			'message'   => 'Thanks for completing the questionnaire!',
		),
	),
	'fields'         => array(
		array(
			'id'         => 1,
			'type'       => 'name',
			'label'      => 'Name',
			'isRequired' => true,
			'nameFormat' => 'advanced',
			'inputs'     => array(
				array( 'id' => '1.2', 'label' => 'Prefix', 'isHidden' => true ),
				array( 'id' => '1.3', 'label' => 'First' ),
				array( 'id' => '1.4', 'label' => 'Middle', 'isHidden' => true ),
				array( 'id' => '1.6', 'label' => 'Last' ),
				array( 'id' => '1.8', 'label' => 'Suffix', 'isHidden' => true ),
			),
		),
		array(
			'id'          => 2,
			'type'        => 'email',
			'label'       => 'Email',
			'isRequired'  => true,
			'placeholder' => 'you@example.com',
		),
		array(
			'id'          => 3,
			'type'        => 'phone',
			'label'       => 'Phone',
			'phoneFormat' => 'standard',
		),
		array(
			'id'          => 4,
			'type'        => 'address',
			'label'       => 'Address',
			'addressType' => 'us',
			'inputs'      => array(
				array( 'id' => '4.1', 'label' => 'Street Address' ),
				array( 'id' => '4.2', 'label' => 'Address Line 2' ),
				array( 'id' => '4.3', 'label' => 'City' ),
				array( 'id' => '4.4', 'label' => 'State' ),
				array( 'id' => '4.5', 'label' => 'ZIP Code' ),
				array( 'id' => '4.6', 'label' => 'Country' ),
			),
		),
		array(
			'id'         => 5,
			'type'       => 'date',
			'label'      => 'Preferred contact date',
			'dateType'   => 'datepicker',
			'dateFormat' => 'mdy',
		),
		array(
			'id'         => 6,
			'type'       => 'time',
			'label'      => 'Preferred contact time',
			// 24-hour to match the HH:MM value from the app's <input type="time">.
			'timeFormat' => '24',
			'inputs'     => array(
				array( 'id' => '6.1', 'label' => 'HH' ),
				array( 'id' => '6.2', 'label' => 'MM' ),
			),
		),
		array(
			'id'      => 7,
			'type'    => 'select',
			'label'   => 'How did you hear about us?',
			'choices' => $choices( array( 'Search engine', 'Social media', 'A friend', 'Other' ) ),
		),
		array(
			'id'      => 8,
			'type'    => 'checkbox',
			'label'   => 'Which topics interest you?',
			'choices' => $choices( array( 'Headless WordPress', 'GraphQL', 'Nuxt' ) ),
			'inputs'  => array(
				array( 'id' => '8.1', 'label' => 'Headless WordPress' ),
				array( 'id' => '8.2', 'label' => 'GraphQL' ),
				array( 'id' => '8.3', 'label' => 'Nuxt' ),
			),
		),
		array(
			'id'      => 9,
			'type'    => 'radio',
			'label'   => 'How experienced are you with headless WordPress?',
			'choices' => $choices( array( 'New to it', 'Some experience', 'Expert' ) ),
		),
		array(
			'id'    => 10,
			'type'  => 'website',
			'label' => 'Website',
		),
		array(
			'id'    => 11,
			'type'  => 'textarea',
			'label' => 'Anything else?',
		),
	),
);

$form_id = GFAPI::add_form( $form );

if ( is_wp_error( $form_id ) ) {
	WP_CLI::error( $form_id->get_error_message() );
}

WP_CLI::success( "Created the Questionnaire form (ID {$form_id})." );
