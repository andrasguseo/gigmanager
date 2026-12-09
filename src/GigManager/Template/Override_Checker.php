<?php

namespace AGU\GigManager\Template;

use AGU\GigManager\Plugin;

defined( 'ABSPATH' ) || exit;

/**
 * Finds theme overrides of GigManager templates that are out of date.
 *
 * Every template carries a `@version` header: the last release that changed
 * its markup or variables. An override copied from an older release, or from
 * before templates were versioned, may be missing newer markup. The result is
 * reported as a Site Health test.
 *
 * @since 1.1.1
 */
class Override_Checker {

	/**
	 * Status: the override matches or is newer than the plugin template.
	 *
	 * @since 1.1.1
	 *
	 * @var string
	 */
	const CURRENT = 'current';

	/**
	 * Status: the override is older than the plugin template.
	 *
	 * @since 1.1.1
	 *
	 * @var string
	 */
	const OUTDATED = 'outdated';

	/**
	 * Status: the override has no `@version` header.
	 *
	 * @since 1.1.1
	 *
	 * @var string
	 */
	const UNVERSIONED = 'unversioned';

	/**
	 * Hook into WordPress.
	 *
	 * @since 1.1.1
	 *
	 * @return void
	 */
	public function hook(): void {
		add_filter( 'site_status_tests', [ $this, 'register_test' ] );
	}

	/**
	 * Register the Site Health test.
	 *
	 * @since 1.1.1
	 *
	 * @param array<string, array<string, mixed>> $tests The registered tests.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function register_test( array $tests ): array {
		$tests['direct']['gigmanager_template_overrides'] = [
			'label' => __( 'GigManager template overrides', 'gigmanager' ),
			'test'  => [ $this, 'run_test' ],
		];

		return $tests;
	}

	/**
	 * Run the Site Health test.
	 *
	 * @since 1.1.1
	 *
	 * @return array<string, mixed>
	 */
	public function run_test(): array {
		$overrides = $this->get_overrides();
		$flagged   = array_filter(
			$overrides,
			static function ( array $override ): bool {
				return self::CURRENT !== $override['status'];
			}
		);

		$result = [
			'label'       => __( 'GigManager template overrides are up to date', 'gigmanager' ),
			'status'      => 'good',
			'badge'       => [
				'label' => __( 'GigManager', 'gigmanager' ),
				'color' => 'blue',
			],
			'description' => '<p>' . esc_html__( 'Your theme either does not override GigManager templates, or its overrides match this version of the plugin.', 'gigmanager' ) . '</p>',
			'actions'     => '',
			'test'        => 'gigmanager_template_overrides',
		];

		if ( empty( $flagged ) ) {
			return $result;
		}

		$items = '';
		foreach ( $flagged as $override ) {
			if ( self::UNVERSIONED === $override['status'] ) {
				/* translators: %s: the plugin template's version. */
				$note = sprintf( __( 'Your copy has no version header. The plugin\'s template is version %s.', 'gigmanager' ), $override['plugin_version'] );
			} else {
				/* translators: 1: version of the copy in the theme, 2: the plugin template's version. */
				$note = sprintf( __( 'Your copy is version %1$s. The plugin\'s template is version %2$s.', 'gigmanager' ), $override['theme_version'], $override['plugin_version'] );
			}

			$items .= '<li><code>' . esc_html( $override['path'] ) . '</code><br>' . esc_html( $note ) . '</li>';
		}

		$result['status']      = 'recommended';
		$result['label']       = __( 'Some GigManager template overrides may be out of date', 'gigmanager' );
		$result['description'] = '<p>' . esc_html__( 'These templates in your theme override GigManager templates that have changed since the override was made. They may be missing newer features or fixes.', 'gigmanager' ) . '</p><ul>' . $items . '</ul>';
		$result['actions']     = '<p>' . esc_html__( 'Compare each file with the same file in the plugin\'s templates folder and copy over the changes. Then set the @version line in your copy to the plugin template\'s version.', 'gigmanager' ) . '</p>';

		return $result;
	}

	/**
	 * Compare every plugin template with its theme override, if any.
	 *
	 * @since 1.1.1
	 *
	 * @return array<int, array<string, string>> One row per overridden template. 'path' is relative to wp-content.
	 */
	public function get_overrides(): array {
		$plugin_dir = Plugin::get()->plugin_path . 'templates/';
		$theme_dir  = trailingslashit( Loader::theme_path() );
		$rows       = [];

		foreach ( (array) glob( $plugin_dir . '*.php' ) as $plugin_file ) {
			$file     = basename( $plugin_file );
			$override = locate_template( $theme_dir . $file );

			if ( ! $override ) {
				continue;
			}

			$plugin_version = $this->read_version( $plugin_file );
			$theme_version  = $this->read_version( $override );

			if ( '' === $theme_version ) {
				$status = self::UNVERSIONED;
			} elseif ( version_compare( $theme_version, $plugin_version, '<' ) ) {
				$status = self::OUTDATED;
			} else {
				$status = self::CURRENT;
			}

			$rows[] = [
				'file'           => $file,
				'path'           => ltrim( str_replace( wp_normalize_path( WP_CONTENT_DIR ), '', wp_normalize_path( $override ) ), '/' ),
				'status'         => $status,
				'theme_version'  => $theme_version,
				'plugin_version' => $plugin_version,
			];
		}

		return $rows;
	}

	/**
	 * Read the `@version` header of a template file.
	 *
	 * @since 1.1.1
	 *
	 * @param string $file The template path.
	 *
	 * @return string The version, or an empty string when there is none.
	 */
	protected function read_version( string $file ): string {
		// get_file_data() expects "Header: value", which docblock tags lack.
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading a local template header.
		$head = (string) file_get_contents( $file, false, null, 0, 8192 );

		if ( preg_match( '/^[ \t]*\*[ \t]*@version[ \t]+(\S+)/m', $head, $matches ) ) {
			return $matches[1];
		}

		return '';
	}
}
