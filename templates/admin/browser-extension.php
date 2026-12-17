<?php
/**
 * This template contains the browser extension settings
 *
 * @version 1.2
 * @package Friends
 */

$blummlet = array(
	'name' => __( 'Subscribe with Friends', 'friends' ),
	'url'  => self_admin_url( 'admin.php?page=add-friend&url=' ) . '{current_url}',
);
$blummy_url = 'https://blummy.com/#add=' . rawurlencode( wp_json_encode( $blummlet ) );
?>
<div class="friends-browser-extension-promo card" style="max-width: 100%; padding: 1em 1.5em;">
	<h2><?php esc_html_e( 'Browser Extensions', 'friends' ); ?></h2>
	<p><?php esc_html_e( 'Use Blummy to subscribe to the page you are visiting. Install the extension from blummy.com, then add your personalized Friends action below. Run it from Blummy to open your Add Friend page with the current URL.', 'friends' ); ?></p>
	<p>
		<a class="button" href="https://blummy.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get Blummy', 'friends' ); ?></a>
		<a class="button button-primary" href="<?php echo esc_url( $blummy_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Add to Blummy', 'friends' ); ?></a>
	</p>
	<h3><?php esc_html_e( 'FediFox for Firefox', 'friends' ); ?></h3>
	<p><?php esc_html_e( 'FediFox by Matthias Pfefferle lets you follow, like, share and reply to ActivityPub profiles and posts from your browser. It requires the ActivityPub plugin and a server with ActivityPub client-to-server API and OAuth support. Connect your account through FediFox; it does not use the Friends API key.', 'friends' ); ?></p>
	<p><a class="button" href="https://addons.mozilla.org/en-US/firefox/addon/fedifox/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get FediFox for Firefox', 'friends' ); ?></a></p>
</div>

<h2><?php esc_html_e( 'Legacy Friends Extension', 'friends' ); ?></h2>
<p><?php esc_html_e( 'The Friends browser extension is no longer offered. Existing installations can continue using the API key below. For new installations, use Blummy or FediFox above.', 'friends' ); ?></p>

<form method="post">
	<?php wp_nonce_field( 'friends-browser-extension' ); ?>
	<table class="form-table">
		<tbody>
			<tr>
				<th><label for="api-key"><?php esc_html_e( 'API Key', 'friends' ); ?></label></th>
				<td>
					<input type="text" id="api-key" value="<?php echo esc_attr( $args['browser-api-key'] ); ?>" class="regular-text" readonly />
					<button class="button" id="copy-api-key"><?php esc_html_e( 'Copy', 'friends' ); ?></button>
					<!-- Revoke API Key -->
					<?php if ( ! empty( $args['browser-api-key'] ) ) : ?>
						<button class="button button-destructive" name="revoke-api-key"><?php esc_html_e( 'Revoke', 'friends' ); ?></button>
					<?php endif; ?>
					<p class="description"><?php esc_html_e( 'This key is for existing Friends extension installations and compatible plugin actions. The Subscribe with Friends action in Blummy does not need it.', 'friends' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>
</form>
