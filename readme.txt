=== ChannelHub AI Chat ===
Contributors: asifzia
Tags: chat, live chat, chatbot, ai, customer support
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add your ChannelHub AI agent to your WordPress site as a floating chat widget.

== Description ==

ChannelHub AI Chat puts the AI agent you built in ChannelHub on every page of your WordPress site. Visitors can ask questions and get answers in a floating chat window.

* Connect your site with three values from your ChannelHub dashboard
* Set the widget title and accent color
* Change the chat icon from ChannelHub without editing your site

You need a ChannelHub account with an agent whose web channel is turned on. The widget does not load until you enter your account details.

== Installation ==

1. Install and activate the plugin.
2. In [ChannelHub](https://portal.channelhub.ai), open Connectors and choose your agent.
3. Turn on the web channel and generate a key.
4. In WordPress, go to Settings > ChannelHub AI Chat.
5. Paste your Tenant ID, Agent ID and API key, then save.

== External services ==

This plugin connects your site to ChannelHub, which runs the AI agent and answers your visitors' messages. The plugin cannot work without it. Nothing is loaded or sent until an administrator saves a Tenant ID, Agent ID and API key.

Once connected, the visitor's browser contacts `https://portal-api.channelhub.ai`:

* On every page view, it loads the widget script and the widget's settings, such as a custom chat icon. It sends your Tenant ID, Agent ID and web channel key. As with any web request, ChannelHub also receives the visitor's IP address and browser details.
* To check for new replies, it sends a randomly generated visitor ID.
* When a visitor sends a message or ends a chat, it sends the visitor ID and any message text.

The widget keeps the visitor ID, conversation ID and recent chat history in the visitor's browser (local storage).

This service is provided by ChannelHub: [terms of service](https://channelhub.ai/terms), [privacy policy](https://channelhub.ai/privacy).

== Frequently Asked Questions ==

= Do I need a ChannelHub account? =

Yes. The plugin shows an agent that you create in ChannelHub.

= Why is the widget not showing? =

Check that the Tenant ID, Agent ID and API key are all saved, and that the agent's web channel is turned on in ChannelHub. If you use a caching plugin, clear its cache.

= Is it safe that the API key is in my page source? =

The web channel key is designed for use in a web page. Do not use any other ChannelHub key in this plugin.

== Screenshots ==

1. The chat window open on a site, with a sample conversation.
2. The chat window on a phone.
3. The settings page, where you connect your ChannelHub agent.

== Changelog ==

= 1.0.0 =
* First release.
