<?php
/**
 * This template contains the Friends 4.5 news entry.
 *
 * @package Friends
 */

?>
<div class="friends-news-entry-body">
	<h2><?php esc_html_e( 'Friends 4.5: Blummy & FediFox', 'friends' ); ?></h2>

	<div class="friends-news-changes">
		<div class="friends-news-change">
			<h4><?php esc_html_e( 'Subscribe with Blummy', 'friends' ); ?></h4>
			<p><?php esc_html_e( 'Blummy replaces the Friends browser extension for subscribing to sites from your browser. Install Blummy, then add your personalized Subscribe with Friends action from Friends → Browser Extensions. Run it on any page to open Add Friend with that page’s URL. No API key is needed.', 'friends' ); ?></p>
			<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=friends-browser-extension' ) ); ?>"><?php esc_html_e( 'Set up browser extensions', 'friends' ); ?></a></p>
		</div>

		<div class="friends-news-change">
			<h4><?php esc_html_e( 'FediFox for Firefox', 'friends' ); ?></h4>
			<p><?php esc_html_e( 'FediFox by Matthias Pfefferle lets you follow, like, share and reply to ActivityPub profiles and posts from your browser. It requires the ActivityPub plugin with client-to-server API and OAuth support. Connect your account through FediFox to get started.', 'friends' ); ?></p>
			<p><a class="button" href="https://addons.mozilla.org/en-US/firefox/addon/fedifox/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get FediFox for Firefox', 'friends' ); ?></a></p>
		</div>
	</div>

	<p><?php esc_html_e( 'The Friends browser extension is no longer offered. Existing installations can continue using their API key and compatible plugin actions.', 'friends' ); ?></p>
</div>
