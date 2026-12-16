<?php
/**
 * Another request, rotating the log while this one writes to it.
 *
 * The package's file functions, called from the Files trait, look in its own
 * namespace first. These do what PHP's do, and move the log away at the worst
 * moment when $GLOBALS['lg_rotates'] names it: just after its size was read,
 * or just before it is opened.
 *
 * @package SugarCommerce\Logger
 */

declare( strict_types=1 );

namespace SugarCommerce\Logger\Traits\Logger;

/**
 * Move the log away, once.
 *
 * @param string $file The file being looked at.
 *
 * @return void
 */
function lg_rotate( string $file ): void {
	if ( ( $GLOBALS['lg_rotates'] ?? '' ) === $file ) {
		$GLOBALS['lg_rotates'] = '';
		\rename( $file, $file . '.moved' );
	}
}

/**
 * @param string $file File.
 *
 * @return int|false
 */
function filesize( string $file ) {
	$size = \filesize( $file );

	lg_rotate( $file );

	return $size;
}

/**
 * @param string $file File.
 * @param string $mode Mode.
 *
 * @return resource|false
 */
function fopen( string $file, string $mode ) {
	lg_rotate( $file );

	return \fopen( $file, $mode );
}
