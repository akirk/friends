# Friends

- Contributors: akirk
- Tags: friends, rss, decentralized, social-network, own-your-data
- Requires PHP: 7.2
- Tested up to: 7.0
- License: GPL-2.0-or-later
- Stable tag: 4.4.0

A self-hosted social reader for WordPress: follow people via RSS and ActivityPub, with multiple themes and a plugin ecosystem.

[![Active Installs](https://img.shields.io/wordpress/plugin/installs/friends?logo=wordpress&logoColor=%23fff&label=Active%20Installs&labelColor=%2323282dA&color=%2323282dA)](https://wordpress.org/plugins/friends/) [![Playground Demo Link](https://img.shields.io/wordpress/plugin/v/friends?logo=wordpress&logoColor=%23fff&label=Playground%20Demo&labelColor=%233858e9&color=%233858e9)](https://playground.wordpress.net/?networking=yes&blueprint-url=https://raw.githubusercontent.com/akirk/friends/refs/heads/main/assets/blueprints/blueprint.json) [![Configured Playground Demo Link](https://img.shields.io/wordpress/plugin/v/friends?logo=wordpress&logoColor=%23fff&label=Configured%20Playground%20Demo&labelColor=%23089809&color=%23089809)](https://playground.wordpress.net/?networking=yes&blueprint-url=https://raw.githubusercontent.com/akirk/friends/refs/heads/main/assets/blueprints/blueprint-prefilled.json)

## Description

The Friends plugin turns your WordPress into a self-hosted social reader. Follow people via RSS and ActivityPub (Mastodon and other Fediverse platforms) and read their posts through one of several built-in themes — Mastodon-style, Google Reader-style, or the default view — with dark mode support.

**Combine this plugin with the ActivityPub plugin to participate in the Fediverse from your own site. Use the Enable Mastodon Apps plugin to use mobile and desktop Mastodon apps with your WordPress.**

The plugin is designed to be extensible: other plugins can add parsers for new feed sources, new themes, and new functionality like saving posts to a collection or sending them to an eReader.

You can...
- Choose from multiple themes: Mastodon-style, Google Reader-style, and a block theme with dark mode.
- Organize your subscriptions into folders.
- Have multiple feeds per person (blog, social media, etc.).
- Categorize incoming content with Post Formats and view all posts of a certain format across your feeds.
- Define rules to filter incoming content.
- Get full-post email notifications from your favorite blogs.
- Save posts to a collection for later reference (via the Post Collection plugin).
- Send posts to your eReader (via the Send to E-Reader plugin).
- Subscribe to sites from your browser using [Blummy](https://blummy.com/), or interact with ActivityPub profiles and posts using [FediFox for Firefox](https://addons.mozilla.org/en-US/firefox/addon/fedifox/).

[![Friends Plugin Demo on Youtube](img/friends-plugin-youtube-thumbnail.png)](https://www.youtube.com/watch?v=4bz6GluXnsk)

### Philosophy

The Friends Plugin was built to make use of what WordPress provides:

- You use the WordPress infrastructure (Gutenberg or Classic Editor, what you prefer) to create your posts.
- Followed people are stored as taxonomy terms, their posts are cached as a custom post type — delete the term to unfollow.
- No extra tables: The Friends plugin just uses a post type, options, and some taxonomies to store its data. When you delete the plugin, your WordPress will be as slim as before.

The logo was created by Ramon Dodd, @ramonopoly. Thank you!

Documentation for the plugin can be found on the [GitHub project Wiki](https://github.com/akirk/friends/wiki).

**Development of this plugin is done [on GitHub](https://github.com/akirk/friends). Pull requests welcome. Please see [issues](https://github.com/akirk/friends/issues) reported there before going to the [plugin forum](https://wordpress.org/support/plugin/friends).**

## Installation

1. Upload the `friends` directory to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress

## Frequently Asked Questions

### Does this plugin create custom tables?
No, all the functionality is achieved with standard WordPress means. Followed people are stored as taxonomy terms, and their posts are cached in a custom post type.

### What's the point? If I want to follow people I can use a social network.
That's exactly the point — with WordPress you own your data and decide where to host it. You get all the benefits of open source software without depending on a third party.

### What happens if I modify or delete a post?
Cached posts are stored as the custom post type `friend_post_cache`. When you unfollow someone, their cached posts are removed with them.

### Is there a browser extension?
Use [Blummy](https://blummy.com/) and add your personalized Subscribe with Friends action from Friends → Browser Extensions. Run it on a page to open Add Friend with its URL; no API key is needed. [FediFox for Firefox](https://addons.mozilla.org/en-US/firefox/addon/fedifox/), by Matthias Pfefferle, supports following, liking, sharing and replying through ActivityPub. It requires the ActivityPub plugin with client-to-server API and OAuth support; connect your account through FediFox. The Friends extension is no longer offered, but its API remains available for existing installations and compatible plugin actions.

## Screenshots

1. Mastodon-style theme
2. Google Reader-style theme
3. Default view with compact mode
4. Multiple feeds per person, even on social networks
5. Categorize incoming content with Post Formats and view all posts of a certain format across your feeds
6. Use rules to filter incoming content
7. Organize subscriptions into folders
8. Followed people are stored as taxonomy terms

## Changelog

### 4.4.0
- Prevent duplicate posts when the same feed item is imported concurrently. ([#736])
- Preserve content warnings when sending and receiving direct messages through Mastodon apps. ([#739])
- Prevent malformed direct messages caused by replacing mentions inside existing HTML links. ([#740])
- Prevent PHP deprecation messages when handling ActivityPub actors without a domain in WebFinger lookups. ([#741])
- Preserve ampersands in imported feed URLs to prevent corrupted links and duplicate posts on newer WordPress versions. ([#742])
- Resolve boosts of boosts to the original post in Mastodon account responses to prevent client refresh failures and crashes. ([#743])
- Use the remote username, handle and profile URL for Mastodon accounts on subscriptions with an ActivityPub feed, preventing duplicated domains in client author displays. ([#744])
- Keep Mastodon boost attachments on the reblogged post only, preventing duplicate media on the outer boost. ([#745])
- Preserve image attachments and alt text in incoming ActivityPub messages and outgoing Mastodon client DMs. ([#746])
- Add a Friends 4.4 news entry covering content warnings and more reliable feed imports. ([#747])

### 4.3.2
- A mention that links to somebody on another server is no longer mistaken for a mention of a friend who happens to have the same name. ([#721])
- Fixed the link preview image being inset with a visible margin in the Mastodon and Twitter themes. ([#722])
- Show likes received on direct messages. ([#723])
- The sidebar Follow field now opens the Add Friend review instead of silently reloading the Friends page. ([#724])
- Accept Mastodon-style handles when adding friends. ([#725])
- Standard-format Friend posts now support link previews. ([#726])
- Redirect to the current subscriptions page after unfriending and remove stale links to the deleted friends-list admin screen. ([#727])
- Use the frontend Following page for subscriptions links instead of the legacy WordPress users screen. ([#728])
- Fix direct message delivery status visibility for latest and consecutive outgoing messages. ([#729])
- Prevent duplicate imports and notifications for future-dated feed items. ([#730])
- Avoid keyword notifications for matches that only appear in known URL tracking parameters. ([#731])
- Restore the setting for choosing the main Friends user. ([#732])
- Add Blockroll integration for exposing Friends subscriptions as a Blogroll block source. ([#733])
- Redirect the friendly Friends settings URL to the settings admin page. ([#734])

### 4.3.1
- Fix direct messages being federated as a Tombstone so they never arrived at the recipient. ([#718])
- Fix a fatal error when receiving a direct message from a sender whose feed doesn't resolve to a friend user. ([#719])

### 4.3.0
- Notify Mastodon apps about received direct messages. ([#711])
- Show a link preview card for posts that link to an article, with a setting to turn it off. ([#712])
- Fix a fatal error that stopped the friends page from rendering when the ActivityPub plugin is not active. ([#714])

### 4.2.2
- Fix the mobile direct messages layout and keyboard behavior. ([#693])
- Add delivery status indicators for ActivityPub direct messages. ([#694])
- Update CI actions to avoid Node module deprecation warnings. ([#695])
- Update CI actions to avoid Node module deprecation warnings. ([#696])
- Show direct message delivery status in the conversation overview and recover delivery tracking for older ActivityPub outbox items. ([#703])
- Quiet public posts created through Mastodon apps are stored as published posts with quiet-public ActivityPub visibility. ([#704])
- Document browser extension inline action responses that can update form state after saving. ([#705])
- Avoid a duplicate-key database error when the same ActivityPub activity is redelivered. ([#707])
- Fix a fatal error when unfollowing an account that isn't a Friends subscription through a Mastodon app. ([#709])

### 4.2.1
- Render ActivityPub custom emoji in actor display names. ([#681])
- Parse direct XML feeds even when they are served with a text/plain content type. ([#683])
- Hydrate Enable Mastodon Apps favourite and bookmark state from Friends reactions. ([#684])
- Fix local replies on cached ActivityPub posts not entering the outbox. ([#685])
- Avoid slow ActivityPub host lookups by caching actor handles for cached posts. ([#686])
- Fix ActivityPub re-follow actions for pending subscriptions. ([#687])
- Update the Playground workflow to add the test link to the pull request description instead of posting a comment. ([#688])
- Clarify ActivityPub feed unfollow and removal actions. ([#689])
- Fix default frontend theme colors so the page follows system dark mode. ([#690])
- Persist Mastodon API boosts locally so announced boosts also appear in Mastodon account statuses. ([#691])

### 4.2.0
- Add a direct messages view with a conversation list and chat layout. ([#671])
- Show direct messages from ActivityPub users you do not follow and surface follower status on their profile. ([#672])
- Link profile message previews to the direct messages view. ([#673])
- Send ActivityPub direct messages through the outbox so delivery can use the normal persistence and retry flow. ([#674])
- Improve direct message links, drafts, grouping, and live refresh behavior. ([#675])
- Support ActivityPub custom emoji in boosted actor names. ([#676])
- Run CI checks on PR heads after the changelog workflow adds its generated commit. ([#677])
- Fix action icon alignment on follower and following pages. ([#678])
- Run normal PR checks after workflow-generated changelog commits. ([#679])

### 4.1.0
- Add a frontend Add Friend page with feed review and OPML import support. ([#516])
- Surface the Friends browser extension in more places so users can discover it: the Browser Extension submenu is now always visible under Friends, the settings page describes what the extension does and links to the Chrome and Firefox stores, and the Tools → Bookmarklets card and README mention it as well. ([#663])
- Document that a category can be specified. ([#664])
- Prevent the ActivityPub plugin from federating cached friend posts so remote content stored locally is never announced as the site's own activity. ([#665])
- Add generic inline browser extension action dispatching so companion plugins can provide authenticated in-popup actions through Friends filters. ([#666])
- Show and pad the welcome content in the shipped frontend themes. ([#667])
- Add WordPress Abilities for AI Assistant to manage Friends subscriptions, feeds, single-feed refreshes, bulk refreshes, and cached timeline items. ([#668])
- Require changelog entries to come from PR body details and add release-prep dry-run validation. ([#669])

### 4.0.6
- Fix conversation accounts for migrated users by falling back to friends_feed_url meta when post_author is 0. ([#655])
- Add a search field to the Followers, Following, and Mutual pages. ([#658])
- Add a Twitter/X-inspired frontend theme. ([#653])
- Avoid a fatal error in follower notifications when the ActivityPub plugin (7.5.0+) passes a WP_Post instead of a Follower model — the email handlers now resolve the Actor via Remote_Actors so new- and lost-follower emails work again, ending the inbox retry loop that this caused. ([#661])
- Mobile fixes: show the Friends icon in the admin bar on mobile and swap the generic group glyph for the Friends logo mark; stack chips and search on separate rows in the Google Reader theme on narrow screens; remove duplicate compose box from the Twitter theme mobile panel. ([#656])
- Fix loading indicator in Google Reader, Mastodon, and Twitter themes spinning the host element's text like a propeller; use a rotating pseudo-element instead. ([#659])
- Twitter theme: add a second widget area ("Friends Sidebar 2") shown in the right column. ([#657])

### 4.0.5
- Fix search pagination losing search results on infinite scroll and add search controls (clear search, sort order). ([#636])
- Fix comment textarea causing horizontal scrollbar on mobile. ([#637])
- Fix TypeError when updating the Friends dashboard widget. ([#638])
- Add ActivityPub integration tests to CI and test for comment federation on cached posts. ([#639])
- Show ActivityPub comment form for posts whose permalink host is a known ActivityPub instance, with a fallback message linking to the source for non-ActivityPub posts. ([#641])
- Add `friends_browser_extension_actions` filter to allow plugins to register actions in the browser extension. ([#642])
- Remove the plugin installer page and update the README for 4.0. ([#643])
- Fix reblog account handle for WordPress blog-wide ActivityPub actors using ?author=0 URLs. ([#644])
- Add compose box to the Mastodon theme with @mention autocomplete and a setting to exclude status posts from the main RSS feed. ([#646])
- Use ap_actor post ID as account ID in Mastodon API when ActivityPub plugin is active. ([#647])
- Remove extra whitespace inside link tags that caused imprecise hover text in templates. ([#649])
- Add collapsible mobile panel for compose and search in Mastodon theme. ([#650])
- Fix Mastodon theme search autocomplete styling and prevent User_Query from returning non-subscription WordPress users. ([#651])

### 4.0.4
- Mastodon theme: compact mode, mobile sidebar, and profile page cosmetics ([#634])

### 4.0.3
- Fix header image centering in Mastodon theme ([#632])
- Fix Mastodon theme design issues ([#630])
- Add AJAX feed refresh on the frontend ([#631])

### 4.0.2
- Clean up edit-friend UI: add username field, remove legacy roles ([#629])
- Fix crash in admin_edit_user_link for virtual subscriptions ([#628])
- Fix fatal error during feed discovery when content is null ([#627])
- Strip style tags and convert iframe embeds during feed sanitization ([#624])
- Defer theme name translations to avoid early textdomain loading ([#625])
- Google Reader: expand single post view, remove comments border ([#623])

### 4.0.1
- Restore Add Friend admin page ([#622])
- Rename Subscriptions to Following in the frontend ([#616])
- Use Friends avatar for non-reblog posts ([#621])
- Fix author page performance regression ([#617])
- Make Mastodon theme header non-sticky on mobile ([#620])
- Fix avatar rendering in Mastodon theme and always show filters ([#615])
- Add ActivityPub subscription status check ([#613])
- Remove Spectre CSS and Sass, use plain CSS with native nesting ([#614])
- Add header image readability styling to all themes ([#612])
- Fix fatal error and stuck Pending migrations ([#610])
- Add new themes to the Friends plugin documentation

### 4.0.0
- Remove Friendship functionality ([#515])
- Provide a block theme for the Friends page ([#362])
- Move post_tag to a friend_tag taxonomy ([#559])
- Implement Dark Mode for Friends Page ([#571])
- Improve Compatibility with ActivityPub 7.0 ([#574])
- Improve ActivityPub integration and migration UI ([#575])
- Use the ActivityPub header image if available ([#576])
- Fix the external actor display ([#577], [#578])
- Improve external mention behavior ([#579])
- Fix the links for ActivityPub comments ([#580])
- Prevent apostrophes in friend usernames and migrate existing ones ([#581])
- Refactor Friend Tag ([#583])
- Use preferredUsername instead of display name for ActivityPub suggested-username ([#585])
- Don't convert replies to comments without mentions ([#586])
- Fix batch pagination bug in migrations and add undo support ([#587])
- Optimize Mastodon API performance ([#592])
- Don't assume WP_HTML_Tag_Processor is available ([#553])
- Add News page with update announcements and migration improvements ([#598])
- Add subscription folders ([#599])
- Fix followers page and add filtering, sorting, and pagination ([#600])
- Add Google Reader theme ([#601])
- Add subscriptions page with filtering, sorting, and pagination ([#603])
- Fix video controls, reaction scroll loss, and PHP warning ([#604])
- Add Mastodon-style theme ([#605])
- Fix folder support in friend-list widget and block ([#607])

### 3.6.0
- Add support for PeerTube ([#546])
- Show as who you'll follow ([#545])
- Add support for following via textbox on Mastodon ([#544])
- Fix broken redirect for non-existing friends ([#539])
- Don't use iframes in autogenerated youtube embeds ([#540])
- Update function call in ActivityPub ([#543])

### 3.5.2
- Expose following list via ActivityPub ([#538])
- Convert query vars serialization to json ([#537])
- Don't replace tags outside of the friends page ([#536])
- Use EMA account data for a local user ([#535])
- EMA: Fix following number for own user ([#534])
- Remove external hover links ([#533])
- Plugin Check Fixes ([#532])
- Ajaxify Post Count display on the main friends page ([#531])
- Always apply replace rules and fix html entity replacing ([#530])

### 3.5.1
- Fix undefined user_id variable ([#525])
- Fix broken rewrite rules ([#524])

### 3.5.0
- Prevent friends page running wide in compact view ([#522])
- Prevent fatal for boosted post ([#521])
- Flush Rewrite Rules later ([#520])

### 3.4.9
- Message fixes ([#518], [#519])
- Display only images in compact mode ([#517])

### 3.4.8
- Enable Mastodon Apps: Fix wrong reblog attribution ([#510])

### 3.4.7
- Remove profile link from the Activitypub Follower e-mail ([#507])
- Add support for Youtube Feeds ([#508])
- Enable Mastodon Apps: Fix broken posting experience without ActivityPub plugin ([#506])

### 3.4.6
- EMA: Fix wrong display of blog author for friends posts in subscriptions ([#505])
- Allow CORS request for moz-extensions to the frontpage ([#501])
- Fix Fatal when accessing the Activitypub outbox ([#504])

### 3.4.5
- Enable Mastodon Apps: Fix user query ([#500])

### 3.4.4
- Friends Page: ensure friends posts can be collapsed / uncollapsed ([#496])
- Friends Page: Allow clicking on collapsed links ([#497])

### 3.4.3
- Rerelease of 3.4.2, which got stuck somewhere on WordPress.org

### 3.4.2
- Many small UI Updates ([#494]):
  - Added a keyboard shortcut for edit (press e) when you have the capabilities to edit a post (for example in a post collection)
  - Don't hide the header overflow in mobile anymore
  - Fix reply menu item to open comments on the same page
  - Add a "still loading" text when loading comments takes long
  - Show reply and boost menu links only for ActivityPub posts
  - Show the comment form even if you disabled commenting globally on your WordPress

### 3.4.1
- DMs: Preview lastest message ([#493])
- Fix broken DMs when using the blog user in Activitypub ([#492])

### 3.4.0
- Fix old posts not being deleted for ActivityPub ([#476])
- Implement DMs for ActivityPub and EMA ([#489])
- Improve Frontend margins ([#490])
- Replace string ids for subscriptions with high ints ([#483])
- Fix redirect after converting user ([#484])
- Fix replying to posts with a different permalink ([#478])
- EMA: Implement following endpoint data ([#480])
- EMA: Remove old filters ([#482])
- Extension: Allow moz-extension as a URL protocol ([#477])

### 3.3.5
- Use Outbox of the upcoming ActivityPub 5.3.0 and fix announce+like bug with Activitypub 5.2.0 ([#463])
- Fix editing widgets in a block theme ([#475])
- Augment bookmarks and favourites endpoints in EMA ([#474])
- Improve the display of boosted posts ([#473])

### 3.3.4
- Reduce the size of the Follow link ([#472])
- Fix unfollowing in Enable Mastodon Apps ([#471])
- Bring back the collapse button for statuses ([#470])
- Update plugins.json by @liviacarolgouvea ([#468])
- Don't rewrite data URLs ([#467])
- Prepare for the next Enable Mastodon Update ([#466])
- Don't add domain for mentions ([#465])
- Boosting: Show when there is a problem retrieving a URL ([#464])
- Fix wrong link in User Notifications ([#462])
- Don't double fetch URL for boosting ([#461])
- Prevent 404s for static templates ([#452])
- ActivityPub parser: avoid PHP warning by @jeherve ([#459])
- Dashboard: make widget title translatable by @jeherve ([#457])
- At A Glance messaging: ensure numbers are correctly displayed by @jeherve ([#458])
- Prevent error when no summary is set ([#453])
- Fix reversed Diff for post updates in the log ([#450])

### 3.3.3
- Remove the setting to change the post formats in the main query loop because it was confusing ([#446])
- Protect posts that I have reacted on ([#447])
- Fix Typo which prevented unannounces ([#443])
- Plugins: Fix the More Details link ([#445])
- Check the right user option about the follower e-mail ([#444])

### 3.3.2
- Fixed sending ActivityPub boosts ([#440])
- Fixed deleting by global retention number ([#439])

### 3.3.1
- Fix some styling issues ([#437])
- Fix FediPress installation ([#435])

### 3.3.0
- Styling Overhaul! ([#431])
- Add the FediPress theme ([#433])
- Incoming Feed Items: Fix in-article hash links ([#426])
- Add more functions for a browser extension ([#427])
- Browser Extension: API Key per user ([#429])
- Fix parsing Pixelfed's Image attachments ([#430])
- Add the friend's avatar to the page header ([#422])
- Add inline follow link ([#432])
- Log the newly supported ActivityPub events to the Friends Log ([#423])
- Augment the ActivityPub New Follower E-Mail ([#434])

### 3.2.3
- ActivityPub: Support update of posts and people ([#421])
- Add support for ActivityPub Move activity ([#420])
- Make tagged Friend Posts accessible ([#419])
- Uninstall: Delete more taxonomy entries ([#415])
- Standardize REST Error messages ([#413])
- Use the ActivityPub blog user as an actor if set to blog profile only ([#411])
- Add a Duplicate Remover ([#409])

### 3.2.2
- Move permissions checks into a dedicated permission_callback ([#408])
- Add more checks around friendships ([#407])

Hoping that this hardening will bring back the plugin to the WordPress.org directory after [this issue](https://www.wordfence.com/threat-intel/vulnerabilities/wordpress-plugins/friends/friends-321-missing-authorization) was reported. While I am unsure it qualified to get the plugin taken down, I've done some hardening and bugfixing in the above pull requests. Unfortunately it was not reported in a way that it could be patched in time. If you have a security issue to report, please follow the instructions on [https://github.com/akirk/friends/blob/main/SECURITY.md](https://github.com/akirk/friends/blob/main/SECURITY.md) and/or report through [https://github.com/akirk/friends/security](https://github.com/akirk/friends/security).

### 3.2.1
- OPML Import: Support OPMLs without nesting ([#403])

### 3.2.0
- Improve Translate Live compatibility ([#401])
- Fix blog follower count in sidebar ([#400])

### 3.1.9
- Fix bug with loading the main theme ([#398])

### 3.1.8
- Fix missing JavaScript on the frontend ([#396])

### 3.1.7
- Add a theme selector ([#393])
- Followers: Add Support for ActivityPub plugins blog profile ([#394])
- Generate the suggested user login from the display name ([#395])

### 3.1.6
- Site Health: Check if the cron job is enabled ([#391])
- Fix starring of a friend ([#392])
- Layout improvements props @liviagouvea in ([#384])

### 3.1.5
- Fix next page articles attached in the wrong place ([#388])
- Allow an extra redirect when discovering feeds ([#389])

### 3.1.4
- Fix Warning:  Undefined variable $account ([#385])
- Fixes for Friend Messages ([#387])
- Add Podcast Support ([#386])

### 3.1.3
- Add AJAX refreshing of feeds ([#382])
- Fix Fatal in the MF2 library ([#381])

### 3.1.2
- Fix support for threads.net ([#378])
- Add a warning if a user has not enabled ActivityPub on their threads.net account ([#377])
- Upgrade and improve the MF2 library ([#374])

### 3.1.1
- Improve Name Detection ([#372])
- Add a Button to the Welcome page ([#373])

### 3.1.0
- Add mark tag CSS to emails to ensure highlighting ([#365])
- Only show the dashboard widgets if the user has enough permissions ([#368])
- Prevent retrieving the same feed in parallel ([#366])
- Add Friend: Use more info from the given URL ([#369])
- Log ActivityPub actions and add the publish date to Announcements ([#364])
- Improve OPML Support ([#370])
- Update blueprints for previewing in WordPress Playground ([#371])

### 3.0.0
- Show Mutual Followers and allow removing of followers ([#359])
- Add an e-mail notification for new and lost followers ([#358])
- Add the ability to disable notifications per post format and feed parser ([#357])
- Fix 404 on the New private post widget props @liviacarolgouvea ([#361])
- Improve ghost.org ActivityPub compatibility ([#356])

[#356]: https://github.com/akirk/friends/pull/356
[#357]: https://github.com/akirk/friends/pull/357
[#358]: https://github.com/akirk/friends/pull/358
[#359]: https://github.com/akirk/friends/pull/359
[#361]: https://github.com/akirk/friends/pull/361
[#364]: https://github.com/akirk/friends/pull/364
[#365]: https://github.com/akirk/friends/pull/365
[#366]: https://github.com/akirk/friends/pull/366
[#368]: https://github.com/akirk/friends/pull/368
[#369]: https://github.com/akirk/friends/pull/369
[#370]: https://github.com/akirk/friends/pull/370
[#371]: https://github.com/akirk/friends/pull/371
[#372]: https://github.com/akirk/friends/pull/372
[#373]: https://github.com/akirk/friends/pull/373
[#374]: https://github.com/akirk/friends/pull/374
[#377]: https://github.com/akirk/friends/pull/377
[#378]: https://github.com/akirk/friends/pull/378
[#381]: https://github.com/akirk/friends/pull/381
[#382]: https://github.com/akirk/friends/pull/382
[#384]: https://github.com/akirk/friends/pull/384
[#385]: https://github.com/akirk/friends/pull/385
[#386]: https://github.com/akirk/friends/pull/386
[#387]: https://github.com/akirk/friends/pull/387
[#388]: https://github.com/akirk/friends/pull/388
[#389]: https://github.com/akirk/friends/pull/389
[#391]: https://github.com/akirk/friends/pull/391
[#392]: https://github.com/akirk/friends/pull/392
[#393]: https://github.com/akirk/friends/pull/393
[#394]: https://github.com/akirk/friends/pull/394
[#395]: https://github.com/akirk/friends/pull/395
[#396]: https://github.com/akirk/friends/pull/396
[#398]: https://github.com/akirk/friends/pull/398
[#400]: https://github.com/akirk/friends/pull/400
[#401]: https://github.com/akirk/friends/pull/401
[#403]: https://github.com/akirk/friends/pull/403
[#407]: https://github.com/akirk/friends/pull/407
[#408]: https://github.com/akirk/friends/pull/408
[#409]: https://github.com/akirk/friends/pull/409
[#411]: https://github.com/akirk/friends/pull/411
[#413]: https://github.com/akirk/friends/pull/413
[#415]: https://github.com/akirk/friends/pull/415
[#419]: https://github.com/akirk/friends/pull/419
[#420]: https://github.com/akirk/friends/pull/420
[#421]: https://github.com/akirk/friends/pull/421
[#422]: https://github.com/akirk/friends/pull/422
[#423]: https://github.com/akirk/friends/pull/423
[#426]: https://github.com/akirk/friends/pull/426
[#427]: https://github.com/akirk/friends/pull/427
[#429]: https://github.com/akirk/friends/pull/429
[#430]: https://github.com/akirk/friends/pull/430
[#431]: https://github.com/akirk/friends/pull/431
[#432]: https://github.com/akirk/friends/pull/432
[#433]: https://github.com/akirk/friends/pull/433
[#434]: https://github.com/akirk/friends/pull/434
[#435]: https://github.com/akirk/friends/pull/435
[#437]: https://github.com/akirk/friends/pull/437
[#439]: https://github.com/akirk/friends/pull/439
[#440]: https://github.com/akirk/friends/pull/440
[#443]: https://github.com/akirk/friends/pull/443
[#444]: https://github.com/akirk/friends/pull/444
[#445]: https://github.com/akirk/friends/pull/445
[#446]: https://github.com/akirk/friends/pull/446
[#447]: https://github.com/akirk/friends/pull/447
[#450]: https://github.com/akirk/friends/pull/450
[#452]: https://github.com/akirk/friends/pull/452
[#453]: https://github.com/akirk/friends/pull/453
[#457]: https://github.com/akirk/friends/pull/457
[#458]: https://github.com/akirk/friends/pull/458
[#459]: https://github.com/akirk/friends/pull/459
[#461]: https://github.com/akirk/friends/pull/461
[#462]: https://github.com/akirk/friends/pull/462
[#463]: https://github.com/akirk/friends/pull/463
[#464]: https://github.com/akirk/friends/pull/464
[#465]: https://github.com/akirk/friends/pull/465
[#466]: https://github.com/akirk/friends/pull/466
[#467]: https://github.com/akirk/friends/pull/467
[#468]: https://github.com/akirk/friends/pull/468
[#470]: https://github.com/akirk/friends/pull/470
[#471]: https://github.com/akirk/friends/pull/471
[#472]: https://github.com/akirk/friends/pull/472
[#473]: https://github.com/akirk/friends/pull/473
[#474]: https://github.com/akirk/friends/pull/474
[#475]: https://github.com/akirk/friends/pull/475
[#476]: https://github.com/akirk/friends/pull/476
[#477]: https://github.com/akirk/friends/pull/477
[#478]: https://github.com/akirk/friends/pull/478
[#480]: https://github.com/akirk/friends/pull/480
[#482]: https://github.com/akirk/friends/pull/482
[#483]: https://github.com/akirk/friends/pull/483
[#484]: https://github.com/akirk/friends/pull/484
[#489]: https://github.com/akirk/friends/pull/489
[#490]: https://github.com/akirk/friends/pull/490
[#492]: https://github.com/akirk/friends/pull/492
[#493]: https://github.com/akirk/friends/pull/493
[#494]: https://github.com/akirk/friends/pull/494
[#496]: https://github.com/akirk/friends/pull/496
[#497]: https://github.com/akirk/friends/pull/497

[#500]: https://github.com/akirk/friends/pull/500

[#501]: https://github.com/akirk/friends/pull/501
[#504]: https://github.com/akirk/friends/pull/504
[#505]: https://github.com/akirk/friends/pull/505

[#506]: https://github.com/akirk/friends/pull/506
[#507]: https://github.com/akirk/friends/pull/507
[#508]: https://github.com/akirk/friends/pull/508

[#510]: https://github.com/akirk/friends/pull/510

[#517]: https://github.com/akirk/friends/pull/517
[#518]: https://github.com/akirk/friends/pull/518
[#519]: https://github.com/akirk/friends/pull/519

[#520]: https://github.com/akirk/friends/pull/520
[#521]: https://github.com/akirk/friends/pull/521
[#522]: https://github.com/akirk/friends/pull/522

[#524]: https://github.com/akirk/friends/pull/524
[#525]: https://github.com/akirk/friends/pull/525

[#530]: https://github.com/akirk/friends/pull/530
[#531]: https://github.com/akirk/friends/pull/531
[#532]: https://github.com/akirk/friends/pull/532
[#533]: https://github.com/akirk/friends/pull/533
[#534]: https://github.com/akirk/friends/pull/534
[#535]: https://github.com/akirk/friends/pull/535
[#536]: https://github.com/akirk/friends/pull/536
[#537]: https://github.com/akirk/friends/pull/537
[#538]: https://github.com/akirk/friends/pull/538

[#539]: https://github.com/akirk/friends/pull/539
[#540]: https://github.com/akirk/friends/pull/540
[#543]: https://github.com/akirk/friends/pull/543
[#544]: https://github.com/akirk/friends/pull/544
[#545]: https://github.com/akirk/friends/pull/545
[#546]: https://github.com/akirk/friends/pull/546
[#362]: https://github.com/akirk/friends/pull/362
[#515]: https://github.com/akirk/friends/pull/515
[#516]: https://github.com/akirk/friends/pull/516
[#547]: https://github.com/akirk/friends/pull/547
[#551]: https://github.com/akirk/friends/pull/551
[#553]: https://github.com/akirk/friends/pull/553
[#559]: https://github.com/akirk/friends/pull/559
[#562]: https://github.com/akirk/friends/pull/562
[#566]: https://github.com/akirk/friends/pull/566
[#567]: https://github.com/akirk/friends/pull/567
[#571]: https://github.com/akirk/friends/pull/571
[#574]: https://github.com/akirk/friends/pull/574
[#575]: https://github.com/akirk/friends/pull/575
[#576]: https://github.com/akirk/friends/pull/576
[#577]: https://github.com/akirk/friends/pull/577
[#578]: https://github.com/akirk/friends/pull/578
[#579]: https://github.com/akirk/friends/pull/579
[#580]: https://github.com/akirk/friends/pull/580
[#581]: https://github.com/akirk/friends/pull/581
[#583]: https://github.com/akirk/friends/pull/583
[#585]: https://github.com/akirk/friends/pull/585
[#586]: https://github.com/akirk/friends/pull/586
[#587]: https://github.com/akirk/friends/pull/587
[#592]: https://github.com/akirk/friends/pull/592
[#598]: https://github.com/akirk/friends/pull/598
[#599]: https://github.com/akirk/friends/pull/599
[#600]: https://github.com/akirk/friends/pull/600
[#601]: https://github.com/akirk/friends/pull/601
[#603]: https://github.com/akirk/friends/pull/603
[#604]: https://github.com/akirk/friends/pull/604
[#605]: https://github.com/akirk/friends/pull/605
[#607]: https://github.com/akirk/friends/pull/607

[#610]: https://github.com/akirk/friends/pull/610
[#612]: https://github.com/akirk/friends/pull/612
[#613]: https://github.com/akirk/friends/pull/613
[#614]: https://github.com/akirk/friends/pull/614
[#615]: https://github.com/akirk/friends/pull/615
[#616]: https://github.com/akirk/friends/pull/616
[#617]: https://github.com/akirk/friends/pull/617
[#620]: https://github.com/akirk/friends/pull/620
[#621]: https://github.com/akirk/friends/pull/621
[#622]: https://github.com/akirk/friends/pull/622

[#623]: https://github.com/akirk/friends/pull/623
[#624]: https://github.com/akirk/friends/pull/624
[#625]: https://github.com/akirk/friends/pull/625
[#627]: https://github.com/akirk/friends/pull/627
[#628]: https://github.com/akirk/friends/pull/628
[#629]: https://github.com/akirk/friends/pull/629

[#630]: https://github.com/akirk/friends/pull/630
[#631]: https://github.com/akirk/friends/pull/631
[#632]: https://github.com/akirk/friends/pull/632

[#634]: https://github.com/akirk/friends/pull/634

[#636]: https://github.com/akirk/friends/pull/636
[#637]: https://github.com/akirk/friends/pull/637
[#638]: https://github.com/akirk/friends/pull/638
[#639]: https://github.com/akirk/friends/pull/639
[#641]: https://github.com/akirk/friends/pull/641
[#642]: https://github.com/akirk/friends/pull/642
[#643]: https://github.com/akirk/friends/pull/643
[#644]: https://github.com/akirk/friends/pull/644
[#646]: https://github.com/akirk/friends/pull/646
[#647]: https://github.com/akirk/friends/pull/647
[#649]: https://github.com/akirk/friends/pull/649
[#650]: https://github.com/akirk/friends/pull/650
[#651]: https://github.com/akirk/friends/pull/651

[#653]: https://github.com/akirk/friends/pull/653
[#655]: https://github.com/akirk/friends/pull/655
[#656]: https://github.com/akirk/friends/pull/656
[#657]: https://github.com/akirk/friends/pull/657
[#658]: https://github.com/akirk/friends/pull/658
[#659]: https://github.com/akirk/friends/pull/659
[#661]: https://github.com/akirk/friends/pull/661

[#663]: https://github.com/akirk/friends/pull/663
[#664]: https://github.com/akirk/friends/pull/664
[#665]: https://github.com/akirk/friends/pull/665
[#666]: https://github.com/akirk/friends/pull/666
[#667]: https://github.com/akirk/friends/pull/667
[#668]: https://github.com/akirk/friends/pull/668
[#669]: https://github.com/akirk/friends/pull/669

[#671]: https://github.com/akirk/friends/pull/671
[#672]: https://github.com/akirk/friends/pull/672
[#673]: https://github.com/akirk/friends/pull/673
[#674]: https://github.com/akirk/friends/pull/674
[#675]: https://github.com/akirk/friends/pull/675
[#676]: https://github.com/akirk/friends/pull/676
[#677]: https://github.com/akirk/friends/pull/677
[#678]: https://github.com/akirk/friends/pull/678
[#679]: https://github.com/akirk/friends/pull/679

[#681]: https://github.com/akirk/friends/pull/681
[#683]: https://github.com/akirk/friends/pull/683
[#684]: https://github.com/akirk/friends/pull/684
[#685]: https://github.com/akirk/friends/pull/685
[#686]: https://github.com/akirk/friends/pull/686
[#687]: https://github.com/akirk/friends/pull/687
[#688]: https://github.com/akirk/friends/pull/688
[#689]: https://github.com/akirk/friends/pull/689
[#690]: https://github.com/akirk/friends/pull/690
[#691]: https://github.com/akirk/friends/pull/691

[#693]: https://github.com/akirk/friends/pull/693
[#694]: https://github.com/akirk/friends/pull/694
[#695]: https://github.com/akirk/friends/pull/695
[#696]: https://github.com/akirk/friends/pull/696
[#703]: https://github.com/akirk/friends/pull/703
[#704]: https://github.com/akirk/friends/pull/704
[#705]: https://github.com/akirk/friends/pull/705
[#707]: https://github.com/akirk/friends/pull/707
[#709]: https://github.com/akirk/friends/pull/709

[#711]: https://github.com/akirk/friends/pull/711
[#712]: https://github.com/akirk/friends/pull/712
[#714]: https://github.com/akirk/friends/pull/714

[#718]: https://github.com/akirk/friends/pull/718
[#719]: https://github.com/akirk/friends/pull/719

[#721]: https://github.com/akirk/friends/pull/721
[#722]: https://github.com/akirk/friends/pull/722
[#723]: https://github.com/akirk/friends/pull/723
[#724]: https://github.com/akirk/friends/pull/724
[#725]: https://github.com/akirk/friends/pull/725
[#726]: https://github.com/akirk/friends/pull/726
[#727]: https://github.com/akirk/friends/pull/727
[#728]: https://github.com/akirk/friends/pull/728
[#729]: https://github.com/akirk/friends/pull/729
[#730]: https://github.com/akirk/friends/pull/730
[#731]: https://github.com/akirk/friends/pull/731
[#732]: https://github.com/akirk/friends/pull/732
[#733]: https://github.com/akirk/friends/pull/733
[#734]: https://github.com/akirk/friends/pull/734

[#736]: https://github.com/akirk/friends/pull/736
[#739]: https://github.com/akirk/friends/pull/739
[#740]: https://github.com/akirk/friends/pull/740
[#741]: https://github.com/akirk/friends/pull/741
[#742]: https://github.com/akirk/friends/pull/742
[#743]: https://github.com/akirk/friends/pull/743
[#744]: https://github.com/akirk/friends/pull/744
[#745]: https://github.com/akirk/friends/pull/745
[#746]: https://github.com/akirk/friends/pull/746
[#747]: https://github.com/akirk/friends/pull/747
