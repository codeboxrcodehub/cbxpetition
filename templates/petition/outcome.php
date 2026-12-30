<?php
/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing petition banner
 *
 * @link       https://codeboxr.com
 * @since      1.0.0
 *
 * @package    CBXPetition
 * @subpackage CBXPetition/templates
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound


$status       = $outcome;
$status_label = $outcome_title;
$meaning      = $outcome_meaning;
$description  = $outcome_description;


if ( $status == '' || $status == 'unknown' || $status == 'pending' ) {
	return '';
}

// SVG path per status. Unlisted statuses get the question mark.
$icons = array(
	'pending'       => 'M12 7v5l3 2',
	'won'           => 'M5 12.5l4.5 4.5L19 7.5',
	'partially_won' => 'M2 12.5l4.5 4.5L15 8.5M13 16l1 1 8-8.5',
	'lost'          => 'M7 7l10 10M17 7L7 17',
	'withdrawn'     => 'M9 7l-5 5 5 5M4 12h10a6 6 0 0 1 6 6',
	'expired'       => 'M7 4h10M7 20h10M8 4c0 5 8 5 8 0M8 20c0-10 8-10 8 0M8 4c0 6 8 10 8 16',
	'superseded'    => 'M5 12h14M13 6l6 6-6 6',
	'no_action'     => 'M6 12h12',
	'unknown'       => 'M9 9a3 3 0 1 1 4 2.8c-.7.3-1 .9-1 1.7M12 17.5v.01',
);
$icon  = isset( $icons[ $status ] ) ? $icons[ $status ] : $icons['unknown'];

$heading_id = 'cbxpetition-outcome-' . absint( $petition_id );

do_action( 'cbxpetition_outcome_before', $petition_id );
?>
    <div class="cbxpetition-outcome cbxpetition-outcome--<?php echo esc_attr( $status ); ?>" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
        <div class="cbxpetition-outcome__header">
		<span class="cbxpetition-outcome__icon" aria-hidden="true">
			<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">
				<path d="<?php echo esc_attr( $icon ); ?>"/>
			</svg>
		</span>
            <div>
                <h3 class="cbxpetition-outcome__title" id="<?php echo esc_attr( $heading_id ); ?>">
					<?php esc_html_e( 'Petition outcome', 'cbxpetition' ); ?>
                </h3>
                <span class="cbxpetition-outcome__status"><?php echo esc_html( $status_label ); ?></span>
				<?php if ( '' !== $meaning ) : ?>
                    <p class="cbxpetition-outcome__meaning"><?php echo esc_html( $meaning ); ?></p>
				<?php endif; ?>
            </div>
        </div>

		<?php if ( '' !== $description ) : ?>
            <div class="cbxpetition-outcome__description">
				<?php echo wp_kses_post( wpautop( $description ) ); ?>
            </div>
		<?php endif; ?>
    </div>
<?php
do_action( 'cbxpetition_outcome_after', $petition_id );
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound