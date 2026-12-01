<?php
/**
 * Error notices — single stacked list (no overlapping View cart buttons).
 *
 * @package SNF_Club_Circuit
 * @version 8.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $notices ) ) {
	return;
}
?>
<ul class="woocommerce-error snfcc-wc-notices snfcc-wc-notices--error" role="alert">
	<?php foreach ( $notices as $notice ) : ?>
		<li class="snfcc-wc-notices__item"<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php echo wc_kses_notice( $notice['notice'] ); ?>
		</li>
	<?php endforeach; ?>
</ul>
