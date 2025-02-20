<?php
/**
 * Ponto de entrada do admin: menu e assets comuns das páginas do Lead Chat.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Admin {

	const CAP = 'manage_options';

	// @var LeadChat_Admin_Page[] Na ordem do menu; a primeira é a página principal.
	private $pages;

	public function __construct() {
		$this->pages = array(
			new LeadChat_Admin_Questions(),
			new LeadChat_Admin_Leads(),
			new LeadChat_Admin_Settings(),
		);
	}

	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		foreach ( $this->pages as $page ) {
			$page->register();
		}
	}

	public function menu() {
		$parent = $this->pages[0]->slug();
		add_menu_page(
			__( 'Lead Chat', 'lead-chat' ),
			__( 'Lead Chat', 'lead-chat' ),
			self::CAP,
			$parent,
			array( $this->pages[0], 'render' ),
			'dashicons-format-chat',
			58
		);
		foreach ( $this->pages as $page ) {
			add_submenu_page( $parent, $page->title(), $page->title(), self::CAP, $page->slug(), array( $page, 'render' ) );
		}
	}

	public function assets( $hook ) {
		foreach ( $this->pages as $page ) {
			if ( false !== strpos( (string) $hook, $page->slug() ) ) {
				LeadChat_Assets::style( 'leadchat-admin', 'assets/css/admin.css' );
				$page->enqueue();
				return;
			}
		}
	}
}
