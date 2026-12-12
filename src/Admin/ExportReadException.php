<?php
/**
 * CleanLinks export read failure.
 *
 * @package WordPress
 * @subpackage CleanLinks
 * @since 1.1.3
 */

namespace MG\CleanLinks\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Signals that the export cannot distinguish the next page from end of data.
 */
class ExportReadException extends \RuntimeException {
}
