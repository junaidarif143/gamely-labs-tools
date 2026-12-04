<?php
/**
 * Cookie-free visitor counts.
 *
 * Pages are cached by the host, so PHP doesn't run on most views. A tiny beacon in the footer
 * posts the page path and the referring site's host to a REST route, which adds one to that
 * day's counts. Nothing about the visitor is stored: no IP, no cookie, no user agent.
 * Bots that don't run JavaScript are not counted. Counts live in one option per day
 * (gl_stats_YYYYMMDD, not autoloaded) and are shown in a dashboard widget.
 */

defined( 'ABSPATH' ) || exit;

const GL_STATS_KEEP_DAYS = 120;

/** Turn a referrer URL into a short source name (host without www), or '' for direct/internal. */
function gl_stats_source( $ref ) {
	$host = strtolower( (string) wp_parse_url( (string) $ref, PHP_URL_HOST ) );
	$host = preg_replace( '/^(www|m|l|lm|old|out)\./', '', $host );
	if ( '' === $host || false !== strpos( $host, 'gamelylabs.com' ) ) {
		return '';
	}
	// Group the common families so the table stays readable.
	$groups = array(
		'google'    => 'google',
		'bing.'     => 'bing',
		'duckduckgo'=> 'duckduckgo',
		'yahoo.'    => 'yahoo',
		'pinterest' => 'pinterest',
		'pin.it'    => 'pinterest',
		'reddit'    => 'reddit',
		'facebook'  => 'facebook',
		'fb.'       => 'facebook',
		'quora'     => 'quora',
		'youtube'   => 'youtube',
		'instagram' => 'instagram',
		'tiktok'    => 'tiktok',
	);
	if ( 't.co' === $host || 'x.com' === $host || 'twitter.com' === $host ) {
		return 'x/twitter';
	}
	foreach ( $groups as $needle => $name ) {
		if ( false !== strpos( $host, $needle ) ) {
			return $name;
		}
	}
	return substr( $host, 0, 40 );
}

add_action( 'rest_api_init', function () {
	register_rest_route(
		'gl/v1',
		'/hit',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'gl_stats_hit',
		)
	);
} );

function gl_stats_hit( WP_REST_Request $req ) {
	$path = (string) $req->get_param( 'p' );
	$path = wp_parse_url( $path, PHP_URL_PATH );
	if ( ! is_string( $path ) || '' === $path || strlen( $path ) > 120 || ! preg_match( '#^/[a-z0-9/_\-.]*$#i', $path ) ) {
		return new WP_REST_Response( null, 204 );
	}
	$src = gl_stats_source( (string) $req->get_param( 'r' ) );
	$app = (string) $req->get_param( 'a' ) === '1';

	$key  = 'gl_stats_' . current_time( 'Ymd' );
	$day  = get_option( $key, array() );
	if ( ! is_array( $day ) ) {
		$day = array();
	}
	$day += array( 'views' => 0, 'pages' => array(), 'refs' => array(), 'app' => 0 );
	$day['views']++;
	if ( $app ) {
		$day['app']++;
	}
	// Cap distinct keys so junk can't bloat the option.
	if ( isset( $day['pages'][ $path ] ) || count( $day['pages'] ) < 200 ) {
		$day['pages'][ $path ] = ( $day['pages'][ $path ] ?? 0 ) + 1;
	}
	if ( '' !== $src && ( isset( $day['refs'][ $src ] ) || count( $day['refs'] ) < 60 ) ) {
		$day['refs'][ $src ] = ( $day['refs'][ $src ] ?? 0 ) + 1;
	}
	update_option( $key, $day, false );

	return new WP_REST_Response( null, 204 );
}

/** The beacon: one small request per page view, after the page has loaded. */
add_action( 'wp_footer', function () {
	if ( is_admin() || is_user_logged_in() || is_preview() || is_customize_preview() || is_404() ) {
		return;
	}
	$url = esc_url_raw( rest_url( 'gl/v1/hit' ) );
	?>
<script>(function(){try{if(navigator.webdriver)return;var d=new URLSearchParams();d.set('p',location.pathname);d.set('r',document.referrer||'');d.set('a',/source=app/.test(location.search)||matchMedia('(display-mode: standalone)').matches?'1':'0');var u=<?php echo wp_json_encode( $url ); ?>;window.addEventListener('load',function(){setTimeout(function(){if(navigator.sendBeacon){navigator.sendBeacon(u,d);}else{fetch(u,{method:'POST',body:d,keepalive:true});}},800);});}catch(e){}})();</script>
	<?php
}, 99 );

/** Delete days older than GL_STATS_KEEP_DAYS once a day. */
add_action( 'gl_stats_cleanup', function () {
	global $wpdb;
	$cut = gmdate( 'Ymd', strtotime( '-' . GL_STATS_KEEP_DAYS . ' days' ) );
	$rows = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'gl\\_stats\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( (array) $rows as $name ) {
		$d = substr( $name, 9 );
		if ( preg_match( '/^\d{8}$/', $d ) && $d < $cut ) {
			delete_option( $name );
		}
	}
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'gl_stats_cleanup' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'gl_stats_cleanup' );
	}
} );

/** Sum the last $days days. */
function gl_stats_range( $days ) {
	$out = array( 'views' => 0, 'pages' => array(), 'refs' => array(), 'app' => 0, 'daily' => array() );
	$now = current_time( 'timestamp' );
	for ( $i = $days - 1; $i >= 0; $i-- ) {
		$ymd = gmdate( 'Ymd', $now - $i * DAY_IN_SECONDS );
		$d   = get_option( 'gl_stats_' . $ymd, array() );
		$v   = is_array( $d ) ? (int) ( $d['views'] ?? 0 ) : 0;
		$out['daily'][ $ymd ] = $v;
		if ( ! $v ) {
			continue;
		}
		$out['views'] += $v;
		$out['app']   += (int) ( $d['app'] ?? 0 );
		foreach ( (array) ( $d['pages'] ?? array() ) as $k => $n ) {
			$out['pages'][ $k ] = ( $out['pages'][ $k ] ?? 0 ) + (int) $n;
		}
		foreach ( (array) ( $d['refs'] ?? array() ) as $k => $n ) {
			$out['refs'][ $k ] = ( $out['refs'][ $k ] ?? 0 ) + (int) $n;
		}
	}
	arsort( $out['pages'] );
	arsort( $out['refs'] );
	return $out;
}

/** Dashboard widget: last 7 and 28 days, daily bars, top sources and pages. */
add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'gl_stats_widget', 'Gamely Labs visitors (no cookies)', function () {
		$w  = gl_stats_range( 7 );
		$m  = gl_stats_range( 28 );
		$mx = max( 1, max( $m['daily'] ) );
		echo '<p style="font-size:14px;margin:0 0 8px"><strong>' . number_format_i18n( $w['views'] ) . '</strong> page views in the last 7 days &middot; <strong>' . number_format_i18n( $m['views'] ) . '</strong> in 28 days &middot; about <strong>' . number_format_i18n( round( $m['views'] / 28, 1 ), 1 ) . '</strong> a day</p>';
		echo '<div style="display:flex;align-items:flex-end;gap:2px;height:70px;border-bottom:1px solid #ccd0d4;margin-bottom:10px" aria-label="Page views per day, last 28 days">';
		foreach ( $m['daily'] as $ymd => $v ) {
			$h = max( 2, round( $v / $mx * 66 ) );
			echo '<span title="' . esc_attr( substr( $ymd, 0, 4 ) . '-' . substr( $ymd, 4, 2 ) . '-' . substr( $ymd, 6, 2 ) . ': ' . $v ) . '" style="flex:1;height:' . (int) $h . 'px;background:' . ( $v ? '#2F4A2C' : '#dcdcde' ) . ';border-radius:2px 2px 0 0"></span>';
		}
		echo '</div>';
		$table = function ( $title, $rows, $label ) {
			echo '<h3 style="margin:12px 0 4px;font-size:13px">' . esc_html( $title ) . '</h3><table class="widefat striped" style="font-size:13px"><tbody>';
			if ( ! $rows ) {
				echo '<tr><td>' . esc_html( $label ) . '</td></tr>';
			}
			foreach ( array_slice( $rows, 0, 10, true ) as $k => $n ) {
				echo '<tr><td>' . esc_html( $k ) . '</td><td style="text-align:right;width:60px">' . number_format_i18n( $n ) . '</td></tr>';
			}
			echo '</tbody></table>';
		};
		$table( 'Where visitors came from (28 days)', $m['refs'], 'No visits from other sites yet. Direct visits and bookmarks are not listed.' );
		$table( 'Top pages (28 days)', $m['pages'], 'No page views counted yet.' );
		if ( $m['app'] ) {
			echo '<p style="margin-top:8px">' . number_format_i18n( $m['app'] ) . ' views came from the installed app.</p>';
		}
	} );
} );
