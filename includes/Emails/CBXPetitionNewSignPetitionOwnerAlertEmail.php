<?php

use Cbx\Petition\CBXSetting;
use Cbx\Petition\Helpers\PetitionHelper;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'CBXPetitionNewSignPetitionOwnerAlertEmail', false ) ) :

	/**
	 * Class CBXPetitionNewSignPetitionOwnerAlertEmail
	 *
	 * Sending email alert to petition owner when a user signs the petition
	 */
	class CBXPetitionNewSignPetitionOwnerAlertEmail extends CBXPetitionEmail {
		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id          = 'new_sign_owner_alert';
			$this->user_email  = false; //alert for owner
			$this->title       = esc_html__( 'New sign petition owner email alert', 'cbxpetition' );
			$this->description = esc_html__( 'Sends notification to petition owner on new sign.', 'cbxpetition' );

			$this->template_html = 'emails/new_sign_owner_alert.php';

			$this->placeholders = [
				'{petition}'                  => '', //html
				'{petition_url}'              => '',//petition plain url
				'{petition_id}'               => '',
				'{petition_title}'            => '',
				'{signature_first_name}'      => '',
				'{signature_last_name}'       => '',
				'{signature_email}'           => '',
				'{signature_comment}'         => '',
				'{signature_id}'              => '',
				'{signature_count}'           => '',
				'{signature_status}'          => '',
				'{signature_status_slug}'     => '',
				'{signature_link}'            => '', //html link to signature on front-end
				'{signature_url}'             => '', //plain text url to signature on front-end
			];

			// Triggers for this email.
			add_action( 'cbxpetition_sign_submit_after_insert', [ $this, 'trigger' ], 10, 3 );

			// Call parent constructor.
			parent::__construct();

			// Other settings. Recipient can be overridden, falls back to petition owner email.
			$this->recipient = $this->get_option( 'recipient', '' );
		}//end method constructor

		/**
		 * Initialise Settings Form Fields - these are generic email options most will use.
		 */
		public function init_form_fields() {
			/* translators: %s: list of placeholders */
			$placeholder_text  = sprintf( __( 'Available placeholders: %s', 'cbxpetition' ), '<code>' . esc_html( implode( '</code>, <code>', array_keys( $this->placeholders ) ) ) . '</code>' );
			$this->form_fields = [
				'enabled'            => [
					'title'   => esc_html__( 'Enable/Disable', 'cbxpetition' ),
					'type'    => 'checkbox',
					'label'   => esc_html__( 'Enable this email notification', 'cbxpetition' ),
					'default' => 'yes'
				],
				/*'recipient'          => [
					'title'       => esc_html__( 'Recipient(s)', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => esc_html__( 'Email Recipient(s). Put multiple as comma. Leave empty to send to the petition owner automatically.', 'cbxpetition' ),
					'placeholder' => esc_html__( 'Email', 'cbxpetition' ),
					'default'     => ''
				],*/
				'subject'            => [
					'title'       => esc_html__( 'Subject', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => $placeholder_text,
					'placeholder' => esc_html__( 'Email subject here', 'cbxpetition' ),
					'default'     => $this->get_default_subject()
				],
				'heading'            => [
					'title'       => esc_html__( 'Email heading', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => $placeholder_text,
					'placeholder' => esc_html__( 'Email heading here', 'cbxpetition' ),
					'default'     => $this->get_default_heading()
				],
				'additional_content' => [
					'title'       => esc_html__( 'Additional content', 'cbxpetition' ),
					'description' => esc_html__( 'Text to appear below the main email content.', 'cbxpetition' ) . ' ' . $placeholder_text,
					'css'         => 'width:400px; height: 75px;',
					'placeholder' => esc_html__( 'N/A', 'cbxpetition' ),
					'type'        => 'textarea',
					'default'     => $this->get_default_additional_content(),
					'desc_tip'    => true
				],
				'email_type'         => [
					'title'       => esc_html__( 'Email type', 'cbxpetition' ),
					'type'        => 'select',
					'description' => esc_html__( 'Choose which format of email to send.', 'cbxpetition' ),
					'default'     => 'html',
					'class'       => 'email_type',
					'options'     => $this->get_email_type_options(),
					'desc_tip'    => true
				],
				'from_name'          => [
					'title'       => esc_html__( 'From Name', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => esc_html__( 'Email sent from name. Put empty to set this from WordPress core or via any smtp plugin.', 'cbxpetition' ),
					'placeholder' => esc_html__( 'From name', 'cbxpetition' ),
					'default'     => ''
				],
				'from_email'         => [
					'title'       => esc_html__( 'From Email', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => esc_html__( 'Email sent from name. Put empty to set this from WordPress core or via any smtp plugin.', 'cbxpetition' ),
					'placeholder' => esc_html__( 'From Email', 'cbxpetition' ),
					'default'     => ''
				],
				'cc'                 => [
					'title'       => esc_html__( 'CC', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => esc_html__( 'Email Recipient(s) as CC. Put multiple as comma.', 'cbxpetition' ),
					'placeholder' => esc_html__( 'Email', 'cbxpetition' ),
					'default'     => ''
				],
				'bcc'                => [
					'title'       => esc_html__( 'BCC', 'cbxpetition' ),
					'type'        => 'text',
					'desc_tip'    => true,
					'description' => esc_html__( 'Email Recipient(s) as BCC. Put multiple as comma.', 'cbxpetition' ),
					'placeholder' => esc_html__( 'Email', 'cbxpetition' ),
					'default'     => ''
				],
			];

		}//end method init_form_fields

		/**
		 * Trigger the sending of this email.
		 *
		 * @param $petition_id
		 * @param $log_id
		 * @param $log_data
		 *
		 * @return void
		 * @since 2.0.0
		 */
		public function trigger( $petition_id, $log_id, $log_data ) {
			$this->object = $log_data;

			// Resolve recipient: owner email or configured override.
			$owner_email = '';
			$petition_id = absint( $petition_id );
			if ( $petition_id > 0 ) {
				$owner_id    = get_post_field( 'post_author', $petition_id );
				$owner_email = get_the_author_meta( 'user_email', $owner_id );
			}

			$recipient = $this->get_option( 'recipient', '' );
			if ( empty( $recipient ) ) {
				$recipient = $owner_email;
			}

			if ( $this->is_enabled() && ! empty( $recipient ) ) {

				$this->recipient = $recipient;

				$sign_status = PetitionHelper::getPetitionSignStates();

				//petition related
				$petition_url                            = esc_url( get_permalink( $petition_id ) );
				$this->placeholders['{petition}']        = '<a href="' . $petition_url . '">' . get_the_title( $petition_id ) . '</a>';
				$this->placeholders['{petition_url}']    = $petition_url;
				$this->placeholders['{petition_id}']     = $petition_id;
				$this->placeholders['{petition_title}']  = get_the_title( $petition_id );
				$this->placeholders['{signature_count}'] = cbxpetition_signature_count( $petition_id );

				// Generate signature link with anchor to exact signature
				$signature_url  = '';
				$signature_link = '';
				if ( $log_id > 0 ) {
					$signature_url = $petition_url . '#cbxpetition_signature_item_' . absint( $log_id );
					/* translators: %s: signature link  */
					$signature_link .= sprintf( wp_kses( __( '<a href="%s">View the signature on the petition page</a>', 'cbxpetition' ), [ 'a' => [ 'href' => [] ] ] ), $signature_url );
				}

				$settings            = new CBXSetting();
				$user_dashboard_page = absint( $settings->get_field( 'user_dashboard_page', 'cbxpetition_front_settings', 0 ) );
				$user_dashboard_url  = get_permalink( $user_dashboard_page );

				$petition_sign_url  = add_query_arg( [
					'view'       => 'signatures',
					'petitionid' => $petition_id,
					'signature_id' => $log_id
				], $user_dashboard_url );

				$this->placeholders['{signature_url}']  = $signature_url;
				$this->placeholders['{signature_link}'] = $signature_link;

				//signature related
				$this->placeholders['{signature_first_name}']  = $log_data['f_name'];
				$this->placeholders['{signature_last_name}']   = $log_data['l_name'];
				$this->placeholders['{signature_email}']       = $log_data['email'];
				$this->placeholders['{signature_comment}']     = $log_data['comment'];
				$this->placeholders['{signature_id}']          = $log_id;
				$this->placeholders['{signature_status}']      = $sign_status[ $log_data['state'] ] ?? '';
				$this->placeholders['{signature_status_slug}'] = $log_data['state'];

				//signature and owner scope related
				$this->placeholders['{signature_edit_url}'] = $petition_sign_url;

				$this->placeholders['{email_heading}'] = $this->get_default_heading();

				$this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
			}
		}//end method trigger

		/**
		 * Get email subject.
		 *
		 * @return string
		 * @since  3.1.0
		 */
		public function get_default_subject() {
			return esc_html__( 'New Signature on Your Petition', 'cbxpetition' );
		}//end method get_default_subject

		/**
		 * Get email heading.
		 *
		 * @return string
		 * @since  3.1.0
		 */
		public function get_default_heading() {
			return esc_html__( 'Your Petition Received a New Signature', 'cbxpetition' );
		}//end method get_default_heading

		/**
		 * Default content to show below main email content.
		 *
		 * @return string
		 * @since 3.7.0
		 */
		public function get_default_additional_content() {
			return '';
		}//end method get_default_additional_content

		/**
		 * Get email content.
		 *
		 * @return string
		 */
		public function get_content() {
			//$this->sending = true;

			if ( 'plain' === $this->get_email_type() ) {
				$email_content = wordwrap( preg_replace( $this->plain_search, $this->plain_replace, wp_strip_all_tags( $this->get_content_plain() ) ), 70 );
			} else {
				$email_content = $this->get_content_html();
			}

			return $email_content;
		}//end method get_content

		/**
		 * Get content html.
		 *
		 * @return string
		 */
		public function get_content_html() {
			return cbxpetition_get_template_html( $this->template_html, [
				'email_heading'      => $this->get_heading(),
				'additional_content' => $this->get_additional_content(),
				'email'              => $this
			] );
		}//end method get_content_html

		/**
		 * Get content plain.
		 *
		 * @return string
		 */
		public function get_content_plain() {
			$message = $this->get_content_html();

			return \Soundasleep\Html2Text::convert( $message );
		}//end method get_content_plain
	}//end class CBXPetitionNewSignPetitionOwnerAlertEmail
endif;

return new CBXPetitionNewSignPetitionOwnerAlertEmail();
