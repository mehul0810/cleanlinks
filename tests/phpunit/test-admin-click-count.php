<?php
/**
 * CleanLinks editor click count tests.
 *
 * @package CleanLinks
 */

namespace MG\CleanLinks\Tests;

use MG\CleanLinks\Admin\Actions;
use MG\CleanLinks\Admin\Export;
use WP_UnitTestCase;

class Test_Admin_Click_Count extends WP_UnitTestCase {
	/**
	 * @dataProvider click_counts
	 */
	public function test_editor_formats_the_absolute_count( $stored, $expected ) {
		$post = self::factory()->post->create_and_get(
			array(
				'post_type'   => 'cleanlinks',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $post->ID, 'cleanlink_redirect_count', $stored );

		ob_start();
		try {
			( new Actions( new Export() ) )->before_preview_changes( $post );
			$output = ob_get_contents();
		} finally {
			ob_end_clean();
		}

		$this->assertSame( 'Viewed: ' . $expected, preg_replace( '/\s+/', ' ', trim( wp_strip_all_tags( $output ) ) ) );
	}

	public static function click_counts() {
		return array(
			array( 0, '0 times' ),
			array( 1, '1 time' ),
			array( 1234, '1,234 times' ),
			array( -1, '1 time' ),
		);
	}
}
