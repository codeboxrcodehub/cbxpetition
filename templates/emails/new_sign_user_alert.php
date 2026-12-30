<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$data = $email->object;

$show_activation = false;
if ( ! is_null( $data ) && isset( $data['activation'] ) && $data['activation'] != '' ) {
    $show_activation = true;
}

do_action( 'cbxpetition_email_header', $email_heading, $email ); ?>
    <div class="content-section">

        <h2 class="heading">{email_heading}</h2>

        <p class="message">
            <strong><?php echo esc_html__( 'Dear {signature_first_name} {signature_last_name},', 'cbxpetition' ); ?></strong><br>
            <?php echo esc_html__( 'Thank you for signing the petition, "{petition}"! Your support is crucial in making a difference.', 'cbxpetition' ); ?>
        </p>

        <div class="form-summary-section">
            <h3 class="form-summary-heading"><?php echo esc_html__( 'Petition Details:', 'cbxpetition' ); ?></h3>

            <table role="presentation" class="form-summary-table" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="form-label" width="35%"><?php echo esc_html__( 'Title:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{petition}</td>
                </tr>

                <tr>
                    <td class="form-label"><?php echo esc_html__( 'Total Signatures:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{signature_count}</td>
                </tr>
            </table>
        </div>

        <div class="quote-section">
            <h4 class="form-summary-heading"><?php echo esc_html__( 'The Letter:', 'cbxpetition' ); ?></h4>
            <p class="quote-text">
                {petition_letter}
            </p>
        </div>

        <div class="form-summary-section">
            <h3 class="form-summary-heading"><?php echo esc_html__( 'Signature Details:', 'cbxpetition' ); ?></h3>

            <table role="presentation" class="form-summary-table" cellpadding="0" cellspacing="0">
                <tr>
                    <td class="form-label" width="35%"><?php echo esc_html__( 'First Name:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{signature_first_name}</td>
                </tr>

                <tr>
                    <td class="form-label"><?php echo esc_html__( 'Last Name:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{signature_last_name}</td>
                </tr>

                <tr>
                    <td class="form-label"><?php echo esc_html__( 'Your Email:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{signature_email}</td>
                </tr>

                <tr>
                    <td class="form-label"><?php echo esc_html__( 'Comment:', 'cbxpetition' ); ?></td>
                    <td class="form-value">{signature_comment}</td>
                </tr>

                <tr>
                    <td class="form-label"><?php echo esc_html__( 'Signature Status:', 'cbxpetition' ); ?></td>
                    <td class="form-value"><span
                                class="component_status_{signature_status_slug}">{signature_status}</span></td>
                </tr>
            </table>
        </div>

        <!-- <?php if ( isset( $data['id'] ) && $data['id'] > 0 ): ?>
        <p class="message"><?php echo '{signature_link}'; ?></p>
        <?php endif; ?> -->

        <?php if ( $show_activation ): ?>
            <div class="content-section">
                <h2><?php esc_html_e( 'Important: Confirm Your Signature', 'cbxpetition' ); ?></h2>
                <div class="divider"></div>
                <p class="message">
                    <?php esc_html_e( 'Once verified, your signature will be counted.', 'cbxpetition' ); ?>
                    <?php esc_html_e( 'To confirm your signature request, please verify your email address by.', 'cbxpetition' ); ?>
                </p>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="button-center">
                            <a href="{signature_activation_url}" class="button"><?php esc_html_e('Verify','cbxpetition'); ?></a>
                            <?php if ( isset( $data['delete_token'] ) && $data['delete_token'] != '' ): ?>
                                <a href="{signature_delete_url}" class="button button-secondary"><?php esc_html_e('Delete Signature','cbxpetition'); ?></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        <?php else: ?>
            <div class="content-section">
                <h2 class="heading"><?php esc_html_e( 'Next Steps: Manage Your Signature', 'cbxpetition' ); ?></h2>
                <div class="divider"></div>
                <p class="message">
                    <?php echo esc_html__( 'Want to make an even bigger impact? Share this petition with your friends and network.', 'cbxpetition' ); ?>
                </p>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="button-center">
                            <a href="{signature_url}" class="button"><?php esc_html_e('View Signature','cbxpetition'); ?></a>
                            <?php if ( isset( $data['delete_token'] ) && $data['delete_token'] != '' ): ?>
                            <a href="{signature_delete_url}" class="button button-secondary"><?php esc_html_e('Delete Signature','cbxpetition'); ?></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php
/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
    echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'cbxpetition_email_footer', $email );

// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound