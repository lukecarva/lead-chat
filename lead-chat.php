<?php
/**
 * Plugin Name:       Lead Chat
 * Plugin URI:        https://github.com/lukecarva/lead-chat
 * Description:       Formulário conversacional flutuante: conduz o visitante por perguntas em formato de chat e captura o lead. Perguntas, mensagens e leads editáveis no painel.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            lukecarva
 * Author URI:        https://github.com/lukecarva
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lead-chat
 * Domain Path:       /languages
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LEADCHAT_VERSION', '1.0.0' );
define( 'LEADCHAT_FILE', __FILE__ );
define( 'LEADCHAT_DIR', plugin_dir_path( __FILE__ ) );
define( 'LEADCHAT_URL', plugin_dir_url( __FILE__ ) );

require_once LEADCHAT_DIR . 'includes/class-leadchat-autoloader.php';
LeadChat_Autoloader::register();

register_activation_hook( __FILE__, array( 'LeadChat_Installer', 'maybe_upgrade' ) );
add_action( 'plugins_loaded', array( 'LeadChat_Plugin', 'boot' ) );
