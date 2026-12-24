<?php
/**
 * Remove the plugin's settings when it is deleted.
 *
 * @package ChannelHub_AI_Chat
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'channelhub_ai_chat_settings' );
