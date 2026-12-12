<?php
/**
 * CleanLinks | Admin Actions.
 *
 * @package WordPress
 * @subpackage CleanLinks
 * @since 1.0.0
 */

namespace MG\CleanLinks\Admin;

use MG\CleanLinks\Includes\Helpers;

/**
 *  Bailout, if accessed directly.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the CleanLinks admin UI: assets, export page, list columns and the submit-box click count.
 *
 * @since 1.0.0
 */
class Actions {
	/**
	 * Export service used by the export admin page.
	 *
	 * @var Export
	 */
	private $export;

	/**
	 * Initialize the class.
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @param Export $export Export service used by the export admin page.
	 * @return void
	 */
	public function __construct( Export $export ) {
		$this->export = $export;
		add_action( 'admin_enqueue_scripts', array( $this, 'register_assets' ) );
		add_filter( 'script_loader_tag', array( $this, 'add_module_type_to_script' ), 10, 3 );
		add_action( 'admin_menu', array( $this, 'register_admin_pages' ) );
		add_action( 'manage_cleanlinks_posts_custom_column', array( $this, 'register_custom_columns' ), 10, 2 );
		add_action( 'post_submitbox_misc_actions', array( $this, 'before_preview_changes' ) );
	}

	/**
	 * Register Admin Pages
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function register_admin_pages() {

		// Export.
		add_submenu_page(
			'edit.php?post_type=cleanlinks',
			esc_html__( 'Export', 'cleanlinks' ),
			esc_html__( 'Export', 'cleanlinks' ),
			'manage_options',
			'cleanlinks_export',
			array( $this, 'render_export_page' ),
			5
		);
	}

	/**
	 * Export Page for CleanLinks.
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @return mixed
	 */
	public function render_export_page() {
		// Check user capabilities.
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php
			// Render Export UI.
			$this->export->render_ui();
			?>

		</div>
		<?php
	}

	/**
	 * Register Assets.
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @param string $hook The current admin page.
	 *
	 * @return void
	 */
	public function register_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! isset( $screen->post_type ) || 'cleanlinks' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style(
			'cleanlink-admin',
			CLEANLINKS_PLUGIN_URL . 'dist/admin.css',
			array(),
			CLEANLINKS_VERSION
		);

		// Properly register the script first.
		wp_register_script(
			'cleanlink-admin',
			CLEANLINKS_PLUGIN_URL . 'dist/admin.js',
			array(), // Dependencies.
			CLEANLINKS_VERSION,
			true // In footer.
		);

		// Enqueue it.
		wp_enqueue_script( 'cleanlink-admin' );
	}

	/**
	 * Filter the script tag for specific handles to add type="module".
	 *
	 * @param string $tag    The original script tag.
	 * @param string $handle The script's registered handle.
	 * @param string $src    The script's source URL.
	 * @return string        Modified script tag if handle matches, original otherwise.
	 */
	public function add_module_type_to_script( $tag, $handle, $src ) {
		if ( 'cleanlink-admin' === (string) $handle ) {
			// Add type="module" to the existing tag instead of replacing it.
			return str_replace( '<script ', '<script type="module" ', $tag );
		}
		return $tag;
	}

	/**
	 * Populate custom columns with data on the cleanlinks admin listing page.
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @param string $column  The name of the column to display.
	 * @param int    $post_id The ID of the current post.
	 *
	 * @return void
	 */
	public function register_custom_columns( $column, $post_id ) {
		switch ( $column ) {
			case 'cleanlink_permalink':
				$default_text = esc_html__( 'Copy URL', 'cleanlinks' );
				$permalink    = get_the_permalink( $post_id );
				?>
				<button
					type="button"
					class="button cleanlinks--copy-button"
					aria-label="<?php echo esc_attr( $permalink ); ?>"
					data-default-text="<?php echo esc_attr( $default_text ); ?>"
					data-copied-text="<?php echo esc_attr__( 'Copied!', 'cleanlinks' ); ?>"
					data-copy-failed-text="<?php echo esc_attr__( 'Copy failed', 'cleanlinks' ); ?>"
					data-url="<?php echo esc_url( $permalink ); ?>"
				>
					<span class="dashicons dashicons-admin-page"></span>
					<span class="cleanlinks--copy-button-text"><?php echo esc_html( $default_text ); ?></span>
				</button>
				<?php
				break;

			case 'redirect_to':
				$redirect_url = get_post_meta( $post_id, 'cleanlink_redirect_url', true );
				$allowed_tags = array(
					'a' => array(
						'href' => array(),
						'rel'  => array(),
					),
				);
				echo wp_kses( make_clickable( esc_url( $redirect_url ? $redirect_url : '' ) ), $allowed_tags );
				break;

			case 'total_clicks':
				$post_status  = get_post_status( $post_id );
				$total_clicks = ( 'publish' !== $post_status ) ? 0 : Helpers::get_total_access_count( $post_id );

				// Display Total Clicks.
				echo absint( $total_clicks );
				break;
		}
	}

	/**
	 * Display link access count in the post submit box.
	 *
	 * @since  1.0.0
	 * @access public
	 *
	 * @param WP_Post $post The post currently being edited.
	 * @return void
	 */
	public function before_preview_changes( $post ) {
		// Bailout, if the post type is not cleanlinks.
		if ( 'cleanlinks' !== $post->post_type ) {
			return;
		}

		// Bailout, if the post is in draft or auto-draft.
		if ( in_array( $post->post_status, array( 'draft', 'auto-draft' ), true ) ) {
			return;
		}

		$count = absint( Helpers::get_total_access_count( $post->ID ) );
		?>
		<div class="misc-pub-section cleanlinks--access-count">
			<span class="dashicons dashicons-external"></span>
			<?php esc_html_e( 'Viewed:', 'cleanlinks' ); ?>
			<span class="cleanlinks--view-times">
				<?php
				printf(
					/* translators: %s: number of times the link has been viewed. */
					esc_html( _n( '%s time', '%s times', $count, 'cleanlinks' ) ),
					esc_html( number_format_i18n( $count ) )
				);
				?>
			</span>
		</div>
		<?php
	}
}
