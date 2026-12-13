<?php
/**
 * Class FeedTest
 *
 * @package Friends
 */

namespace Friends;

/**
 * Mock the time() function.
 *
 * @param      bool $set_time  set the time.
 *
 * @return     bool  The (non-moving) time.
 */
function time( $set_time = false ) {
	static $time;
	if ( ! isset( $time ) ) {
		$time = \time();
	}
	if ( $set_time ) {
		$time = strtotime( $set_time, $time );
	}
	return $time;
}

/**
 * Test the Feed
 */
class FeedTest extends \WP_UnitTestCase {
	/**
	 * User ID of a friend at friend.local
	 *
	 * @var int
	 */
	private $friend_id;

	/**
	 * User ID of a alex at alexander.kirk.at
	 *
	 * @var int
	 */
	private $alex;

	/**
	 * Setup the unit tests.
	 */
	public function set_up() {
		parent::set_up();
		update_option( 'friends_enable_wp_friendships', true );

		$this->factory->post->create(
			array(
				'post_type'     => 'post',
				'post_title'    => 'First Friend Post',
				'post_date_gmt' => '2018-05-01 10:00:00',
				'post_status'   => 'private',
			)
		);

		$this->factory->post->create(
			array(
				'post_type'     => 'post',
				'post_title'    => 'Public Friend Post',
				'post_date_gmt' => '2018-05-02 10:00:00',
				'post_status'   => 'publish',
			)
		);

		$friend = User::create( 'friend.local', 'subscription', 'http://friend.local/' );
		$this->friend_id = $friend->ID;

		$alex = User::create( 'alex.kirk.at', 'subscription', 'http://alex.kirk.at/' );
		$this->alex = $alex->ID;

		update_option( 'home', 'http://friend.local' );

		fetch_feed( '' ); // load SimplePie.
	}

	public function tear_down() {
		// Reset mock time to real current time to prevent test pollution.
		time( '@' . \time() );
		parent::tear_down();
	}

	/**
	 * From the core unit tests, a way to get the RSS2 feed. Modified to make sure any accidential output is included.
	 *
	 * @param  string $url The URL that would appear to WordPress to have been called.
	 * @return string      The returned feed.
	 *
	 * @throws \Exception Relaying any exception.
	 */
	public function get_rss2( $url ) {
		$display_errors = ini_get( 'display_errors' );
		ini_set( 'display_errors', 0 );

		ob_start();
		$this->go_to( $url );
		// Nasty hack! In the future it would better to leverage do_feed( 'rss2' ).
		global $post;
		try {
			require ABSPATH . 'wp-includes/feed-rss2.php';
			$out = ob_get_clean();
			ini_set( 'display_errors', $display_errors );
		} catch ( \Exception $e ) {
			$out = ob_get_clean();
			ini_set( 'display_errors', $display_errors );
			throw $e;
		}
		return $out;
	}

	/**
	 * Common code for testing parsing a feed.
	 *
	 * @param      string $file  A SimplePie File.
	 * @param      User   $user   The optional user, otherwise the friend_id will be used.
	 */
	private function feed_parsing_test( $file, ?User $user = null ) {
		if ( is_null( $user ) ) {
			$user = User::get_user_by_id( $this->friend_id );
		}
		$friends = Friends::get_instance();
		$friends->feed->register_parser( 'local', new Feed_Parser_Local_File( $friends->feed ) );
		add_filter( 'friends_pre_check_url', '__return_true' );
		do {
			if ( ! isset( $feeds[ $file ] ) ) {
				$feeds[ $file ] = $user->save_feed(
					$file,
					array( 'parser' => 'local' )
				);
			}
			$user_feed = $feeds[ $file ];

			$new_items = $user->retrieve_posts_from_feeds( array( $user_feed ) );
			$deleted_items = Friends::get_instance()->delete_outdated_posts();
			$new_item_ids = array_keys( $new_items );
			$new_items_ids = array_diff( $new_item_ids, $deleted_items );
			$new_items = array_intersect_key( $new_items, array_flip( $new_items_ids ) );
			$file = ( yield $new_items );
		} while ( $file );
		remove_filter( 'friends_pre_check_url', '__return_true' );
	}

	/**
	 * Test parsing a feed.
	 */
	public function test_parse_feed() {
		$feed_1_private_post = __DIR__ . '/data/friend-feed-1-private-post.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed_1_private_post );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );

		// Parse again, there should not be new items.
		$feed_parsing_test->send( $feed_1_private_post );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
	}

	/**
	 * Cache ActivityPub objects by ID while retaining their public links and old rows.
	 *
	 * @dataProvider activitypub_cache_states
	 * @param bool $legacy Whether the cached post predates canonical GUID storage.
	 */
	public function test_activitypub_object_identity_and_public_link( $legacy ) {
		$user = User::get_user_by_id( $this->friend_id );
		$feed = $user->save_feed( 'http://friend.local/activitypub', array( 'parser' => 'simplepie' ) );
		$this->assertNotWPError( $feed );
		$object_id = 'https://mastodon.local/users/example/statuses/123?a=1&b=2';
		$public_url = 'https://mastodon.local/@example/123';
		$post_id = 0;
		if ( $legacy ) {
			$post_id = self::factory()->post->create(
				array(
					'post_type' => Friends::CPT,
					'post_author' => $this->friend_id,
					'guid' => $public_url,
					'meta_input' => array( 'external-id' => $object_id ),
				)
			);
		}
		$item = new Feed_Item(
			array(
				'permalink' => $public_url,
				'_external_id' => $object_id,
				'content' => 'The same remote object.',
				'date' => gmdate( 'c', \time() - 10 ),
			)
		);
		$new_posts = Friends::get_instance()->feed->process_incoming_feed_items( array( $item ), $feed );
		$this->assertCount( $legacy ? 0 : 1, $new_posts );
		if ( ! $legacy ) {
			$post_id = (int) array_keys( $new_posts )[0];
			$this->assertSame( 'https://mastodon.local/users/example/statuses/123?a=1&amp;b=2', get_post( $post_id )->guid );
		}
		$this->assertSame( $post_id, (int) Feed::url_to_postid( $object_id ) );
		$this->assertSame( $post_id, (int) Feed::url_to_postid( $public_url ) );
		$this->assertSame( $public_url, get_permalink( $post_id ) );

		// Core rewrites GUID escaping on updates, but both identifiers must still resolve.
		wp_update_post( array( 'ID' => $post_id, 'post_title' => 'Updated remote post.' ) );
		wp_cache_flush();
		$this->assertSame( $post_id, (int) Feed::url_to_postid( $object_id ) );
		$this->assertSame( $post_id, (int) Feed::url_to_postid( $public_url ) );
		$this->assertSame( array(), Friends::get_instance()->feed->process_incoming_feed_items( array( $item ), $feed ) );
	}

	/**
	 * Existing and newly cached objects must resolve through the same identifiers.
	 *
	 * @return array Cache states.
	 */
	public static function activitypub_cache_states() {
		return array( 'new' => array( false ), 'legacy' => array( true ) );
	}

	/**
	 * Test parsing a feed with ampersand URLs.
	 */
	public function test_parse_feed_with_url_ampersand() {
		$feed_url_ampersand = __DIR__ . '/data/friend-feed-url-ampersand.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed_url_ampersand );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		$permalink = 'http://example.org/test?url=with&parameters=that&contain=ampersands';
		$user = User::get_user_by_id( $this->friend_id );
		$remote_post_ids = $user->get_remote_post_ids();
		$this->assertArrayHasKey( $permalink, $remote_post_ids );
		$post_id = (int) $remote_post_ids[ $permalink ];
		$this->assertArrayHasKey( $post_id, $new_items );
		$this->assertSame( $post_id, (int) Feed::url_to_postid( $permalink ) );

		// Parse again, there should not be new items.
		$feed_parsing_test->send( $feed_url_ampersand );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
	}

	/**
	 * Test parsing a feed does not recreate future-dated posts.
	 */
	public function test_parse_feed_deduplicates_future_posts() {
		$user = User::get_user_by_id( $this->friend_id );
		$friends = Friends::get_instance();
		$parser = new Feed_Parser_Local_File( $friends->feed );
		$friends->feed->register_parser( 'local', $parser );
		add_filter( 'friends_pre_check_url', '__return_true' );

		$user_feed = $user->save_feed(
			'http://friend.local/feed/',
			array( 'parser' => 'local' )
		);
		$this->assertNotWPError( $user_feed );

		$item = new Feed_Item(
			array(
				'permalink'     => 'http://friend.local/future-post',
				'title'         => 'Future Friend Post',
				'content'       => 'This post is scheduled.',
				'date'          => time() + DAY_IN_SECONDS,
				'comment_count' => 0,
			)
		);

		$new_items = $friends->feed->process_incoming_feed_items( array( $item ), $user_feed );
		$this->assertCount( 1, $new_items );

		$posts = get_posts(
			array(
				'post_type'   => Friends::CPT,
				'post_status' => 'any',
				'numberposts' => -1,
				'meta_key'    => 'feed_url',
				'meta_value'  => $user_feed->get_url(),
			)
		);
		$this->assertCount( 1, $posts );
		$this->assertEquals( 'future', $posts[0]->post_status );

		$new_items = $friends->feed->process_incoming_feed_items( array( $item ), $user_feed );
		$this->assertCount( 0, $new_items );

		$posts = get_posts(
			array(
				'post_type'   => Friends::CPT,
				'post_status' => 'any',
				'numberposts' => -1,
				'meta_key'    => 'feed_url',
				'meta_value'  => $user_feed->get_url(),
			)
		);
		$this->assertCount( 1, $posts );

		remove_filter( 'friends_pre_check_url', '__return_true' );
	}

	public function test_pollable_feed_retrieval_skips_feeds_currently_being_polled() {
		$user = User::get_user_by_id( $this->friend_id );
		$friends = Friends::get_instance();
		$friends->feed->register_parser( 'local', new Feed_Parser_Local_File( $friends->feed ) );
		add_filter( 'friends_pre_check_url', '__return_true' );

		$file = __DIR__ . '/data/friend-feed-1-private-post.rss';
		$user_feed = $user->save_feed(
			$file,
			array(
				'parser' => 'local',
				'active' => true,
			)
		);
		$this->assertNotWPError( $user_feed );

		$user_feed->set_polling_now();
		$new_items = $user->retrieve_posts_from_active_feeds( false );
		$this->assertCount( 0, $new_items );
		$this->assertSame( 0, $this->get_friend_post_count_by_feed_url( $file ) );

		remove_filter( 'friends_pre_check_url', '__return_true' );
	}

	/**
	 * Get the number of cached friend posts for the given feed URL.
	 *
	 * @param string $feed_url The feed URL.
	 * @return int
	 */
	private function get_friend_post_count_by_feed_url( $feed_url ) {
		return count(
			get_posts(
				array(
					'post_type'   => Friends::CPT,
					'post_status' => 'any',
					'numberposts' => -1,
					'meta_key'    => 'feed_url',
					'meta_value'  => $feed_url,
				)
			)
		);
	}

	/**
	 * Test parsing a direct feed URL that is served as text/plain.
	 */
	public function test_parse_direct_feed_url_with_text_plain_content_type() {
		$url = 'https://example.org/feed.xml';

		$mock_text_plain_feed = function ( $preempt, $request, $request_url ) use ( $url ) {
			if ( $request_url !== $url ) {
				return $preempt;
			}

			return array(
				'headers'  => array(
					'content-type' => 'text/plain; charset=utf-8',
				),
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				'body'     => file_get_contents( __DIR__ . '/data/friend-feed-1-public-post.rss' ),
				'response' => array(
					'code' => 200,
				),
			);
		};
		add_filter( 'pre_http_request', $mock_text_plain_feed, 10, 3 );

		$parser = new Feed_Parser_SimplePie( Friends::get_instance()->feed );
		$items  = $parser->fetch_feed( $url );

		remove_filter( 'pre_http_request', $mock_text_plain_feed, 10 );

		$this->assertNotWPError( $items );
		$this->assertCount( 1, $items );
	}

	/**
	 * Test parsing a feed with identical posts.
	 */
	public function test_parse_feed_with_identical_posts() {
		$identical_posts = __DIR__ . '/data/friend-feed-identical-posts.rss';
		$feed_parsing_test = $this->feed_parsing_test( $identical_posts );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );

		// Parse again, there should not be new items.
		$feed_parsing_test->send( $identical_posts );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
	}

	/**
	 * Test parsing a feed with identical posts after the fold.
	 */
	public function test_parse_feed_with_identical_posts_after_fold() {
		$identical_posts_after_fold = __DIR__ . '/data/friend-feed-identical-posts-after-fold.rss';
		$feed_parsing_test = $this->feed_parsing_test( $identical_posts_after_fold );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 11, $new_items );

		// Parse again, there should not be new items.
		$feed_parsing_test->send( $identical_posts_after_fold );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
	}

	/**
	 * Test parsing a feed with identical posts after the fold.
	 */
	public function test_parse_feed_with_double_encoded_title() {
		$matt = User::create( 'ma.tt', 'subscription', 'http://ma.tt/' );

		$photomatt_tumblr = __DIR__ . '/data/photomatt-tumblr-com.rss';
		$feed_parsing_test = $this->feed_parsing_test( $photomatt_tumblr, $matt );

		$feed_parsing_test->current();
		$posts = get_posts( $matt->modify_get_posts_args_by_author( array( 'post_type' => Friends::CPT ) ) );
		$this->assertStringContainsString( '’', $posts[0]->post_title );
		$this->assertStringContainsString( '’', $posts[1]->post_title );
		$this->assertStringContainsString( '’', $posts[2]->post_title );
	}

	public function test_feed_item_revisions_modified_content() {
		$feed_1_public_post = __DIR__ . '/data/friend-feed-1-public-post.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed_1_public_post, User::get_user_by_id( $this->alex ) );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		$post_id = key( $new_items );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( $feed_1_public_post );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( __DIR__ . '/data/friend-feed-1-public-post-modified-content.rss' );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 1, wp_get_post_revisions( $post_id ) );
	}

	public function test_feed_item_revisions_modified_title() {
		$feed_1_public_post = __DIR__ . '/data/friend-feed-1-public-post.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed_1_public_post, User::get_user_by_id( $this->alex ) );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		$post_id = key( $new_items );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( $feed_1_public_post );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( __DIR__ . '/data/friend-feed-1-public-post-modified-title.rss' );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 1, wp_get_post_revisions( $post_id ) );
	}

	public function test_feed_item_revisions_modified_title_content() {
		$feed_1_public_post = __DIR__ . '/data/friend-feed-1-public-post.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed_1_public_post, User::get_user_by_id( $this->alex ) );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		$post_id = key( $new_items );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( $feed_1_public_post );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 0, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( __DIR__ . '/data/friend-feed-1-public-post-modified-title.rss' );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 1, wp_get_post_revisions( $post_id ) );

		$feed_parsing_test->send( __DIR__ . '/data/friend-feed-1-public-post-modified-content.rss' );
		$this->assertCount( 0, $feed_parsing_test->current() );
		$this->assertCount( 2, wp_get_post_revisions( $post_id ) );
	}

	private function get_user_feed( $user, $url, $interval, $modifier ) {
		return $user->save_feed(
			$url,
			array(
				'active'   => true,
				'interval' => $interval,
				'modifier' => $modifier,
			)
		);
	}

	public function test_poll_interval() {
		$user = User::get_user_by_id( $this->alex );

		// Stop the clock by using our mock function for the first time.
		time();

		// Linear.
		$user_feed = $this->get_user_feed( $user, 'http://example.org/1', 3600, 100 );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+1 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+1 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );

		// Linear, migrated.
		$user_feed = $this->get_user_feed( $user, 'http://example.org/2', 0, 0 );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+1 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+1 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );

		// +50% upon every call.
		$user_feed = $this->get_user_feed( $user, 'http://example.org/3', 3600, 150 );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+60 minutes' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+90 minutes' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+135 minutes' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );

		// Double upon every call.
		$user_feed = $this->get_user_feed( $user, 'http://example.org/4', 3600, 200 );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+1 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+2 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
		$user_feed->was_polled();

		time( '+4 hour' );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() - User_Feed::INTERVAL_BACKTRACK ), $user_feed->get_next_poll() );
	}

	public function get_sorted_feeds( $feeds ) {
		usort(
			$feeds,
			function ( $a, $b ) {
				$c = strcmp( $a->get_next_poll(), $b->get_next_poll() );
				if ( 0 !== $c ) {
					return $c;
				}

				return strcmp( $a->get_url(), $b->get_url() );
			}
		);

		return array_map(
			function ( $feed ) {
				// Remove http://example.org/.
				return intval( substr( $feed->get_url(), 19 ) );
			},
			$feeds
		);
	}

	public function test_due_feeds() {
		$user = User::get_user_by_id( $this->alex );

		// Stop the clock by using our mock function for the first time.
		time();

		// 1. Linear.
		$this->get_user_feed( $user, 'http://example.org/1', 3600, 100 );
		// 2. Every two hours.
		$this->get_user_feed( $user, 'http://example.org/2', 7200, 100 );
		// 3. Almost upon every call (this is to change and verify the order).
		$this->get_user_feed( $user, 'http://example.org/3', 3600, 199 );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 2, 3 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 3 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 2 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 3, 1 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 2 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 2 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 3, 1 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}

		time( '+1 hour' );

		$due_feeds = $user->get_due_feeds();
		$this->assertEquals( array( 1, 2 ), $this->get_sorted_feeds( $due_feeds ) );
		foreach ( $due_feeds as $user_feed ) {
			$user_feed->was_polled();
		}
	}

	public function test_feed_of_wp_user_backed_friend_resolves_to_that_user() {
		add_filter( 'friends_pre_check_url', '__return_true' );

		// Friends created before the switch to subscription terms store their
		// feeds as object terms on the WP user, without a parent term.
		$user_id = $this->factory->user->create(
			array(
				'user_login' => 'wp-user-friend',
				'user_url'   => 'http://wp-user-friend.local/',
				'role'       => 'subscription',
			)
		);
		$user = new User( $user_id );
		$feed_url = 'http://wp-user-friend.local/feed';
		$user_feed = $user->save_feed( $feed_url, array( 'parser' => 'simplepie', 'active' => true ) );
		$this->assertNotWPError( $user_feed );
		$this->assertEquals( 0, get_term( $user_feed->get_id(), User_Feed::TAXONOMY )->parent );

		// Looked up without the user at hand, the feed must still find it.
		$user_feed = User_Feed::get_by_url( $feed_url );
		$this->assertNotWPError( $user_feed );

		$friend_user = $user_feed->get_friend_user();
		$this->assertInstanceOf( User::class, $friend_user );
		$this->assertEquals( $user_id, $friend_user->ID );

		remove_filter( 'friends_pre_check_url', '__return_true' );
	}

	public function test_orphaned_feed_term_resolves_to_no_user() {
		$term = wp_insert_term( 'http://orphaned-feed.local/feed', User_Feed::TAXONOMY );
		$this->assertNotWPError( $term );

		$user_feed = User_Feed::get_by_url( 'http://orphaned-feed.local/feed' );
		$this->assertNotWPError( $user_feed );
		$this->assertFalse( $user_feed->get_friend_user() );
	}

	public function test_cron_refresh_processes_feeds() {
		$user = User::get_user_by_id( $this->friend_id );
		$friends = Friends::get_instance();
		$friends->feed->register_parser( 'local', new Feed_Parser_Local_File( $friends->feed ) );
		add_filter( 'friends_pre_check_url', '__return_true' );

		$file = __DIR__ . '/data/friend-feed-1-private-post.rss';
		$user_feed = $user->save_feed( $file, array( 'parser' => 'local', 'active' => true ) );
		$this->assertNotWPError( $user_feed );

		// Verify the feed is found as due and its friend user resolves via the parent term.
		$due_feeds = User_Feed::get_all_due();
		$found = false;
		foreach ( $due_feeds as $feed ) {
			if ( $feed->get_url() === $file ) {
				$found = true;
				$friend_user = $feed->get_friend_user();
				$this->assertNotFalse( $friend_user, 'get_friend_user() must resolve for due feeds' );
				$this->assertInstanceOf( Subscription::class, $friend_user );
				break;
			}
		}
		$this->assertTrue( $found, 'The saved feed should appear in get_all_due()' );

		// Run the cron handler via its action hook to test the full hook chain.
		do_action( 'cron_friends_refresh_feeds' );

		$posts = get_posts(
			array(
				'post_type'   => Friends::CPT,
				'post_status' => 'any',
				'numberposts' => -1,
				'tax_query'   => array(
					array(
						'taxonomy' => Subscription::TAXONOMY,
						'field'    => 'term_id',
						'terms'    => $user->get_term_id(),
					),
				),
			)
		);
		$this->assertGreaterThan( 0, count( $posts ), 'Cron feed refresh should create posts' );

		remove_filter( 'friends_pre_check_url', '__return_true' );
	}

	public function test_double_polling_prevention() {
		$user = User::get_user_by_id( $this->alex );

		// Stop the clock by using our mock function for the first time.
		time();

		$user_feed = $this->get_user_feed( $user, 'http://example.org/1', 3600, 100 );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$this->assertTrue( $user_feed->can_be_polled_now() );
		$user_feed->set_polling_now();
		$this->assertFalse( $user_feed->can_be_polled_now() );

		time( '+5 minutes' );
		$this->assertTrue( $user_feed->can_be_polled_now() );
		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() ), $user_feed->get_next_poll() );
		$user_feed->was_polled();
		$this->assertFalse( $user_feed->can_be_polled_now() );

		$this->assertEquals( gmdate( 'Y-m-d H:i:s', time() + 3000 ), $user_feed->get_next_poll() );
		time( '+20 minutes' );
		$this->assertFalse( $user_feed->can_be_polled_now() );
		time( '+30 minutes' );
		$this->assertTrue( $user_feed->can_be_polled_now() );

	}

	public function test_external_comments() {
		$zylstra = __DIR__ . '/data/zylstra.rss';
		$feed_parsing_test = $this->feed_parsing_test( $zylstra );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 25, $new_items );
		$new_post_ids = array_keys( $new_items );
		$post_id = end( $new_post_ids );
		$post = get_post( $post_id );

		$this->assertEquals( 'https://www.zylstra.org/blog/2022/10/habet-machina-translatio-lingua-latina/', $post->guid );
		$this->assertEquals( 6, $post->comment_count );

		$this->assertEquals( 'https://www.zylstra.org/blog/2022/10/habet-machina-translatio-lingua-latina/feed/', get_post_meta( $post_id, Feed::COMMENTS_FEED_META, true ) );
	}

	public function test_global_retention_count() {
		$this->assertTrue( Friends::get_retention_number() > 10 );
		$user = User::get_user_by_id( $this->friend_id );

		$feed = __DIR__ . '/data/friend-feed-10-posts.rss';
		$feed_parsing_test = $this->feed_parsing_test( $feed, $user );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 10, $new_items );
		$count = wp_count_posts( Friends::CPT );

		$this->assertEquals( 10, $count->publish );
		$this->assertTrue( Friends::get_retention_number() > 10 );

		// Now we fetch it again, there are no posts.
		$feed_parsing_test->send( $feed );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 10, $count->publish );

		// Now we'll set the global retention and fetch again.
		update_option( 'friends_retention_number', 10 );
		$this->assertEquals( 10, Friends::get_retention_number() );

		// We're just at the limit, so nothing should change.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 10, $count->publish );

		// Now we'll reduce the global retention and fetch again.
		update_option( 'friends_retention_number', 9 );
		$this->assertEquals( 9, Friends::get_retention_number() );

		// It's not enabled, so nothing should change.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 10, $count->publish );

		update_option( 'friends_enable_retention_number', true );

		// Now finally, it should go down to 9.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 9, $count->publish );

		// No new items but one more than we had.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 9, $count->publish );

		update_option( 'friends_enable_retention_number', false );

		// Since retention limiting was disabled, it should go back up to 10.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 10, $count->publish );

		$user->set_retention_number( 7 );
		// Nothing should change since it's not enabled.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 10, $count->publish );

		$user->set_retention_number_enabled( true );
		// Now the number should go down to 7.
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 7, $count->publish );

		$user->set_retention_number( 5 );
		// Let's react on the first post to protect it from deletion.
		$posts = get_posts(
			array(
				'numberposts' => 1,
				'post_type'   => Friends::CPT,
				'order'	   => 'ASC',
				'orderby'	 => 'date',
			)
		);

		$reaction = '2764';
		$emoji = Reactions::validate_emoji( $reaction );
		$this->assertEquals( $emoji, '❤️' );
		$ret = apply_filters( 'friends_react', null, $posts[0]->ID, $reaction );
		$this->assertTrue( !! $ret );

		// Now the number should go down to 6 (because 1 is protected).
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 6, $count->publish );

		// Now let's disable the protection.
		update_option( 'friends_retention_delete_reacted', true );
		// Now the number should go down to 5 (because 1 is no longer protected).
		$feed_parsing_test->send( $feed );
		$new_items = $feed_parsing_test->current();
		$this->assertCount( 0, $new_items );
		wp_cache_delete( _count_posts_cache_key( Friends::CPT, '' ), 'counts' );
		$count = wp_count_posts( Friends::CPT );
		$this->assertEquals( 5, $count->publish );
	}

	public function test_podcast() {
		$podcast = __DIR__ . '/data/podcast-feed.rss';
		$feed_parsing_test = $this->feed_parsing_test( $podcast );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 1, $new_items );
		$post_id = key( $new_items );

		$post = get_post( $post_id );

		$this->assertEquals( 'https://podcast.local/2022/10/episode-1/', $post->guid );
		$this->assertStringContainsString( '<!-- wp:audio -->', $post->post_content );
		$this->assertStringContainsString( 'first-episode.mp3', $post->post_content );
	}

	public function test_import_feedland_opml() {
		add_filter( 'friends_pre_check_url', '__return_true' );

		$opml = file_get_contents( __DIR__ . '/data/feedland.opml' );
		$feeds = Import::opml( $opml );
		$users_created = count( $feeds );
		$feeds_imported = 0;
		foreach ( $feeds as $user => $user_feeds ) {
			$feeds_imported += count( $user_feeds );
		}
		$this->assertEquals( 34, $users_created );
		$this->assertEquals( 34, $feeds_imported );
	}

	public function test_import_friends_opml() {
		add_filter( 'friends_pre_check_url', '__return_true' );

		$opml = file_get_contents( __DIR__ . '/data/friends.opml' );
		$feeds = Import::opml( $opml );
		$users_created = count( $feeds );
		$feeds_imported = 0;
		foreach ( $feeds as $user => $user_feeds ) {
			$feeds_imported += count( $user_feeds );
		}
		$this->assertEquals( 22, $users_created );
		$this->assertEquals( 24, $feeds_imported );
	}

	public function test_youtube_feed() {
		$youtube = __DIR__ . '/data/youtube.xml';
		$feed_parsing_test = $this->feed_parsing_test( $youtube );

		$new_items = $feed_parsing_test->current();
		$this->assertCount( 15, $new_items );
		$post_id = key( $new_items );
		$post = get_post( $post_id );

		$this->assertEquals( 'https://www.youtube.com/watch?v=mqoowQVxr9E', $post->guid );
		$this->assertStringContainsString( '<!-- wp:embed', $post->post_content );
	}

	public function test_simplepie_hashtag_extraction() {
		// Create a mock SimplePie feed item with hashtags
		$friends_feed = Friends::get_instance()->feed;
		$parser = new Feed_Parser_SimplePie( $friends_feed );

		// Create a test feed item
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/post-with-hashtags',
				'title'     => 'Post with #hashtag in title',
				'content'   => 'This is a test post with #testing and #another-hashtag in the content!',
			)
		);

		$tags = $parser->extract_hashtags( $feed_item );

		$this->assertContains( 'hashtag', $tags );
		$this->assertContains( 'testing', $tags );
		$this->assertContains( 'another-hashtag', $tags );
		$this->assertCount( 3, $tags );
	}

	public function test_simplepie_hashtag_extraction_with_duplicates() {
		$friends_feed = Friends::get_instance()->feed;
		$parser = new Feed_Parser_SimplePie( $friends_feed );

		// Create a test feed item with duplicate hashtags
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/post-with-duplicate-hashtags',
				'title'     => 'Post with #duplicate hashtag',
				'content'   => 'This post has #duplicate hashtags and #duplicate again',
			)
		);

		$tags = $parser->extract_hashtags( $feed_item );

		$this->assertContains( 'duplicate', $tags );
		$this->assertEquals( 1, array_count_values( $tags )['duplicate'] ); // Should appear only once
	}

	public function test_simplepie_hashtag_extraction_filters_short_tags() {
		$friends_feed = Friends::get_instance()->feed;
		$parser = new Feed_Parser_SimplePie( $friends_feed );

		// Create a test feed item with short hashtags that should be filtered
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/post-with-short-hashtags',
				'title'     => 'Post with #a single letter hashtag',
				'content'   => 'This post has #b and #validtag hashtags',
			)
		);

		// Use reflection to access private method  
		$tags = $parser->extract_hashtags( $feed_item );

		$this->assertNotContains( 'a', $tags );
		$this->assertNotContains( 'b', $tags );
		$this->assertContains( 'validtag', $tags );
		$this->assertCount( 1, $tags );
	}

	public function test_feed_processing_with_hashtags_and_setting() {
		// Ensure the friend_tag taxonomy is registered and CPT is using new taxonomy
		Friends::get_instance()->register_friend_tag_taxonomy();
		unregister_post_type( Friends::CPT );
		Friends::get_instance()->register_custom_post_type();
		
		// Ensure auto-tagging is enabled for this test
		delete_option( 'friends_disable_auto_tagging' );
		
		// Test that hashtags are processed and applied correctly
		$user = User::get_user_by_id( $this->alex );
		
		// Create a feed for the user if none exists
		$feeds = $user->get_active_feeds();
		if ( empty( $feeds ) ) {
			$user_feed = $user->save_feed(
				'https://example.com/feed.xml',
				array( 'parser' => 'simplepie' )
			);
			$this->assertNotWPError( $user_feed );
		} else {
			$user_feed = $feeds[0];
		}

		// Create a mock feed item with hashtags
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/hashtag-test-' . wp_rand(),
				'title'     => 'Test Post with #feedtest',
				'content'   => 'This is a test with #feedtest and #unittest hashtags',
				'date'      => time() - 100,
			)
		);
		
		// Simulate SimplePie parser hashtag extraction
		$parser = new Feed_Parser_SimplePie( Friends::get_instance()->feed );
		$extracted_tags = $parser->extract_hashtags( $feed_item );
		$feed_item->friend_tags = $extracted_tags;
		
		$feed_items = array( $feed_item );
		$new_posts = Friends::get_instance()->feed->process_incoming_feed_items( $feed_items, $user_feed );

		$this->assertNotEmpty( $new_posts );
		$this->assertCount( 1, $new_posts );
		$post_id = array_keys( $new_posts )[0];

		// Check that hashtags were applied
		$tags = wp_get_post_terms( $post_id, Friends::TAG_TAXONOMY );
		$tag_names = wp_list_pluck( $tags, 'name' );

		$this->assertContains( 'feedtest', $tag_names );
		$this->assertContains( 'unittest', $tag_names );
	}

	public function test_feed_processing_with_duplicate_hashtags_does_not_error() {
		// Ensure the friend_tag taxonomy is registered and CPT is using new taxonomy.
		Friends::get_instance()->register_friend_tag_taxonomy();
		unregister_post_type( Friends::CPT );
		Friends::get_instance()->register_custom_post_type();

		delete_option( 'friends_disable_auto_tagging' );

		$user = User::get_user_by_id( $this->alex );

		$feeds = $user->get_active_feeds();
		if ( empty( $feeds ) ) {
			$user_feed = $user->save_feed(
				'https://example.com/feed.xml',
				array( 'parser' => 'simplepie' )
			);
			$this->assertNotWPError( $user_feed );
		} else {
			$user_feed = $feeds[0];
		}

		// A remote post can list the same hashtag more than once; wp_set_object_terms()
		// would otherwise try to insert the same term_relationships row twice and
		// trigger a duplicate-key database error.
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/duplicate-hashtag-test-' . wp_rand(),
				'title'     => 'Test Post with duplicate hashtag',
				'content'   => 'This is a test with a duplicated hashtag',
				'date'      => time() - 50,
			)
		);
		$feed_item->friend_tags = array( 'duplicatetag', 'duplicatetag' );

		$feed_items = array( $feed_item );
		$new_posts = Friends::get_instance()->feed->process_incoming_feed_items( $feed_items, $user_feed );

		$this->assertNotEmpty( $new_posts );
		$this->assertCount( 1, $new_posts );
		$post_id = array_keys( $new_posts )[0];

		$tags = wp_get_post_terms( $post_id, Friends::TAG_TAXONOMY );
		$tag_names = wp_list_pluck( $tags, 'name' );

		$this->assertContains( 'duplicatetag', $tag_names );
		$this->assertCount( 1, $tag_names );
	}

	public function test_feed_processing_respects_disable_auto_tagging() {
		// Ensure the friend_tag taxonomy is registered and CPT is using new taxonomy
		Friends::get_instance()->register_friend_tag_taxonomy();
		unregister_post_type( Friends::CPT );
		Friends::get_instance()->register_custom_post_type();
		
		// Enable disable option
		update_option( 'friends_disable_auto_tagging', true );

		$user = User::get_user_by_id( $this->alex );
		
		// Create a feed for the user if none exists
		$feeds = $user->get_active_feeds();
		if ( empty( $feeds ) ) {
			$user_feed = $user->save_feed(
				'https://example.com/feed.xml',
				array( 'parser' => 'simplepie' )
			);
			$this->assertNotWPError( $user_feed );
		} else {
			$user_feed = $feeds[0];
		}

		// Create a mock feed item with hashtags and mention tags
		$feed_item = new Feed_Item(
			array(
				'permalink' => 'https://example.com/disabled-hashtag-test-' . wp_rand(),
				'title'     => 'Test Post with #disabledhashtag',
				'content'   => 'This should not get hashtag tags but should get mentions',
				'date'      => time() - 200,
			)
		);
		
		// Simulate SimplePie parser hashtag extraction
		$parser = new Feed_Parser_SimplePie( Friends::get_instance()->feed );
		$extracted_tags = $parser->extract_hashtags( $feed_item );
		$feed_item->friend_tags = $extracted_tags;
		$feed_item->friend_mention_tags = array( 'mention-testuser' );

		$feed_items = array( $feed_item );
		$new_posts = Friends::get_instance()->feed->process_incoming_feed_items( $feed_items, $user_feed );

		$this->assertNotEmpty( $new_posts );
		$this->assertCount( 1, $new_posts );
		$post_id = array_keys( $new_posts )[0];

		// Check that hashtags were NOT applied but mentions were
		$tags = wp_get_post_terms( $post_id, Friends::TAG_TAXONOMY );
		$tag_names = wp_list_pluck( $tags, 'name' );

		$this->assertNotContains( 'disabledhashtag', $tag_names );
		$this->assertContains( 'mention-testuser', $tag_names );

		// Clean up
		delete_option( 'friends_disable_auto_tagging' );
	}
}
