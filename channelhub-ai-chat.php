<?php
/**
 * Plugin Name: ChannelHub AI Chat
 * Description: Adds your ChannelHub AI agent to your site as a floating chat widget. Requires a ChannelHub account.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: ChannelHub
 * Author URI: https://channelhub.ai
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: channelhub-ai-chat
 *
 * @package ChannelHub_AI_Chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHANNELHUB_AI_CHAT_VERSION', '1.0.0' );
define( 'CHANNELHUB_AI_CHAT_OPTION', 'channelhub_ai_chat_settings' );
define( 'CHANNELHUB_AI_CHAT_HANDLE', 'channelhub-ai-chat' );

// Can be overridden in wp-config.php to point at a staging server.
if ( ! defined( 'CHANNELHUB_AI_CHAT_API_BASE' ) ) {
	define( 'CHANNELHUB_AI_CHAT_API_BASE', 'https://portal-api.channelhub.ai' );
}

/**
 * Default settings. The account values are blank, so nothing loads until an
 * administrator connects the site.
 *
 * @return array
 */
function channelhub_ai_chat_default_settings() {
	return array(
		'tenant_id'     => '',
		'agent_id'      => '',
		'api_key'       => '',
		'agent_name'    => __( 'Chat with us', 'channelhub-ai-chat' ),
		'color'         => '#0c2140',
		'show_branding' => 0,
	);
}

/**
 * Saved settings merged over the defaults.
 *
 * @return array
 */
function channelhub_ai_chat_get_settings() {
	$saved = get_option( CHANNELHUB_AI_CHAT_OPTION, array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), channelhub_ai_chat_default_settings() );
}

/**
 * Whether all the account values have been entered.
 *
 * @param array $settings Plugin settings.
 * @return bool
 */
function channelhub_ai_chat_is_configured( $settings ) {
	return '' !== $settings['tenant_id'] && '' !== $settings['agent_id'] && '' !== $settings['api_key'];
}

/**
 * Register the option and its sanitizer.
 */
function channelhub_ai_chat_register_settings() {
	register_setting(
		'channelhub_ai_chat_group',
		CHANNELHUB_AI_CHAT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'channelhub_ai_chat_sanitize_settings',
		)
	);
}
add_action( 'admin_init', 'channelhub_ai_chat_register_settings' );

/**
 * Sanitize submitted settings.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function channelhub_ai_chat_sanitize_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = channelhub_ai_chat_default_settings();
	$clean    = array();

	foreach ( array( 'tenant_id', 'agent_id', 'api_key', 'agent_name' ) as $field ) {
		$clean[ $field ] = isset( $input[ $field ] ) ? trim( sanitize_text_field( $input[ $field ] ) ) : '';
	}
	// These are opaque identifiers, and the widget builds request URLs from them.
	foreach ( array( 'tenant_id', 'agent_id', 'api_key' ) as $field ) {
		$clean[ $field ] = preg_replace( '/[^A-Za-z0-9_-]/', '', $clean[ $field ] );
	}
	if ( '' === $clean['agent_name'] ) {
		$clean['agent_name'] = $defaults['agent_name'];
	}

	$color          = isset( $input['color'] ) ? sanitize_hex_color( $input['color'] ) : '';
	$clean['color'] = $color ? $color : $defaults['color'];

	$clean['show_branding'] = empty( $input['show_branding'] ) ? 0 : 1;

	return $clean;
}

/**
 * Add the settings page.
 */
function channelhub_ai_chat_admin_menu() {
	add_options_page(
		__( 'ChannelHub AI Chat', 'channelhub-ai-chat' ),
		__( 'ChannelHub AI Chat', 'channelhub-ai-chat' ),
		'manage_options',
		'channelhub-ai-chat',
		'channelhub_ai_chat_render_settings_page'
	);
}
add_action( 'admin_menu', 'channelhub_ai_chat_admin_menu' );

/**
 * Add a Settings link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function channelhub_ai_chat_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=channelhub-ai-chat' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'channelhub-ai-chat' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'channelhub_ai_chat_action_links' );

/**
 * Render the settings page.
 */
function channelhub_ai_chat_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = channelhub_ai_chat_get_settings();
	$fields   = array(
		'tenant_id'  => __( 'Tenant ID', 'channelhub-ai-chat' ),
		'agent_id'   => __( 'Agent ID', 'channelhub-ai-chat' ),
		'api_key'    => __( 'API key', 'channelhub-ai-chat' ),
		'agent_name' => __( 'Widget title', 'channelhub-ai-chat' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'ChannelHub AI Chat', 'channelhub-ai-chat' ); ?></h1>

		<?php if ( function_exists( 'channelhub_chat_get_settings' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'The older "ChannelHub Chat Widget" plugin is also active. Deactivate it so visitors do not see two chat widgets.', 'channelhub-ai-chat' ); ?></p></div>
		<?php endif; ?>

		<?php if ( channelhub_ai_chat_is_configured( $settings ) ) : ?>
			<p><?php esc_html_e( 'Your account details are saved, and the chat widget is loading on your site.', 'channelhub-ai-chat' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'Enter your Tenant ID, Agent ID and API key to show the chat widget on your site.', 'channelhub-ai-chat' ); ?></p>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'In ChannelHub, open Connectors, choose your agent, turn on its web channel and generate a key. Then copy the three values here.', 'channelhub-ai-chat' ); ?>
			<a href="https://portal.channelhub.ai" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open ChannelHub', 'channelhub-ai-chat' ); ?></a>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'channelhub_ai_chat_group' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $field => $label ) : ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( 'channelhub-ai-chat-' . $field ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<input type="text" class="regular-text" autocomplete="off"
								id="<?php echo esc_attr( 'channelhub-ai-chat-' . $field ); ?>"
								name="<?php echo esc_attr( CHANNELHUB_AI_CHAT_OPTION . '[' . $field . ']' ); ?>"
								value="<?php echo esc_attr( $settings[ $field ] ); ?>" />
							<?php if ( 'api_key' === $field ) : ?>
								<p class="description"><?php esc_html_e( 'Use the web channel key only. It is visible in your page source, so never paste another ChannelHub key here.', 'channelhub-ai-chat' ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><label for="channelhub-ai-chat-color"><?php esc_html_e( 'Accent color', 'channelhub-ai-chat' ); ?></label></th>
					<td><input type="color" id="channelhub-ai-chat-color" name="<?php echo esc_attr( CHANNELHUB_AI_CHAT_OPTION . '[color]' ); ?>" value="<?php echo esc_attr( $settings['color'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit link', 'channelhub-ai-chat' ); ?></th>
					<td>
						<label>
							<input type="checkbox" value="1" name="<?php echo esc_attr( CHANNELHUB_AI_CHAT_OPTION . '[show_branding]' ); ?>" <?php checked( $settings['show_branding'], 1 ); ?> />
							<?php esc_html_e( 'Show "Powered by ChannelHub" in the chat window', 'channelhub-ai-chat' ); ?>
						</label>
					</td>
				</tr>
			</table>
			<p class="description"><?php esc_html_e( 'Once connected, visitors\' browsers load the widget from ChannelHub, and their chat messages are sent to ChannelHub to be answered. See the plugin readme for details.', 'channelhub-ai-chat' ); ?></p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Load the widget on the front end once the site is connected.
 */
function channelhub_ai_chat_enqueue() {
	if ( ! channelhub_ai_chat_is_configured( channelhub_ai_chat_get_settings() ) ) {
		return;
	}
	wp_enqueue_script(
		CHANNELHUB_AI_CHAT_HANDLE,
		untrailingslashit( CHANNELHUB_AI_CHAT_API_BASE ) . '/widget.js',
		array(),
		CHANNELHUB_AI_CHAT_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'channelhub_ai_chat_enqueue' );

/**
 * Add the widget's data attributes, which it reads from its own script tag.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @return string
 */
function channelhub_ai_chat_script_tag( $tag, $handle ) {
	if ( CHANNELHUB_AI_CHAT_HANDLE !== $handle ) {
		return $tag;
	}
	$settings   = channelhub_ai_chat_get_settings();
	$attributes = array(
		'data-tenant'     => $settings['tenant_id'],
		'data-agent'      => $settings['agent_id'],
		'data-key'        => $settings['api_key'],
		'data-api-base'   => untrailingslashit( CHANNELHUB_AI_CHAT_API_BASE ),
		'data-agent-name' => $settings['agent_name'],
		'data-color'      => $settings['color'],
		'data-branding'   => $settings['show_branding'] ? 'true' : 'false',
	);

	$processor = new WP_HTML_Tag_Processor( $tag );
	while ( $processor->next_tag( 'script' ) ) {
		if ( null === $processor->get_attribute( 'src' ) ) {
			continue;
		}
		foreach ( $attributes as $name => $value ) {
			$processor->set_attribute( $name, $value );
		}
		break;
	}
	return $processor->get_updated_html();
}
add_filter( 'script_loader_tag', 'channelhub_ai_chat_script_tag', 10, 2 );
