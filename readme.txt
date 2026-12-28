=== iweb4u Human Live Chat ===
Contributors: chatbell
Tags: live chat, chat, customer service, contact, website chat
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Live chat with real people: visitors write, your phone rings, and you or your team answer under your real first names.

== Description ==

iweb4u Human Live Chat brings ChatBell to your WordPress website: live chat answered by real people. A visitor writes, your phone rings, and you or someone from your team answers, under your real first name. If nobody is available, the window says so honestly and takes a message with e-mail or phone number, which you receive by e-mail.

**Price:** 29 a month in CHF, EUR or USD, plus VAT where applicable (Switzerland and Liechtenstein: 8.1%). The first month is free. One version with everything included; you can cancel any time in your account.

This plugin adds the ChatBell chat window to your WordPress website. You need a ChatBell account: https://chatbell.io/en/wordpress/

**What your visitors get**

* A chat button at the bottom right; the window never opens by itself
* Answers from people, shown with their real first name
* “Available now” or “Not available right now” in the window, so nobody writes into the void
* A message form with e-mail or phone when nobody is around
* Window texts in English, German, French, Italian, Spanish, Portuguese and Dutch

**What your team gets**

* A notification on your phone when somebody writes, without an app from a store
* Up to five people per chat, at the computer or on the phone
* Each person decides when their phone may ring
* Saved replies, internal notes, handing a conversation to a colleague
* A “Book an appointment” button with your own booking link

**Privacy by design**

* ChatBell sets no cookies and does not store the visitor’s IP address in the chat
* Conversations are deleted after 90 days, messages left by visitors after 12 months
* Developed and operated in Switzerland

== External services ==

This plugin connects your website to the ChatBell service, which runs on the ChatBell chat server at webcheck-pro.ch (operated by the provider of ChatBell, iweb4u Aliquò, Switzerland).

* **What is loaded and when:** Only after you have entered the key of your chat under Settings → ChatBell, every page of your website (not the admin area) loads the script https://webcheck-pro.ch/chat.js. Without a key the plugin makes no connection at all.
* **What is sent:** When the page has loaded, the visitor’s browser asks webcheck-pro.ch for the settings of your chat (your chat key and the page language). Only when a visitor opens the window and writes are the messages, the time, the language and the page address sent to the chat server. If the visitor leaves a message, the name and the e-mail address or phone number they enter are sent as well.
* **Only if you switch on the optional assistant** in your ChatBell account (off by default): ChatBell reads up to 25 public pages of your website, and the visitor’s questions are processed by a language model at Google Cloud in the European Union to write the answer. Questions and answers are not stored there.
* **What is not done:** ChatBell sets no cookies and does not store the visitor’s IP address in the chat. Like every web server, the chat server keeps access logs (including the IP address) for 14 days for operation and security.

Terms of service: https://chatbell.io/en/terms/
Privacy policy: https://chatbell.io/en/privacy/

Your own privacy policy should mention the chat, and the assistant if you use it; your ChatBell account contains a suggested text.

== Installation ==

1. Install the plugin under Plugins → Add New Plugin (search for “iweb4u Human Live Chat”, or upload the ZIP file), then activate it.
2. Open Settings → ChatBell. If you have no account yet, the button “Try free for 30 days” takes you to the sign-up on chatbell.io.
3. Enter the key of your chat: in your ChatBell account under “Account and team” → “Install”, or, for a chat set up by a web agency, in the agency panel on the page “ChatBell” (“Set up” → “Install”). You can also paste the whole line of code; the key is taken from it.
4. Open your website: the chat button appears at the bottom right.
5. On your phone, open your ChatBell account once in the browser and allow notifications (on an iPhone, add the page to your home screen first).

The chat only runs on the websites entered for your chat.

== Frequently Asked Questions ==

= Is ChatBell a chatbot? =

No. People answer: you or your team, under your real first names. No conversation goes to a language model unless you switch on the optional assistant in your ChatBell account. It is off by default, costs nothing extra and answers simple questions from the content of your website, either only when nobody from your team is there or first, until the visitor asks for a person. The chat window always marks its answers as automatic.

= Do I need an account? =

Yes. The plugin only adds the chat window; the chat itself runs on the ChatBell service. Sign up on https://chatbell.io — the first month is free.

= What does it cost? =

29 a month in CHF, EUR or USD, plus VAT where applicable. Unlimited conversations, up to five people per chat, no extra charges for features.

= What happens when nobody is available? =

If nobody answers within two minutes, or nobody is available, the window says so honestly and takes the visitor’s name, e-mail or phone and request. You receive it by e-mail.

= Does ChatBell set cookies? =

No. ChatBell sets no cookies. During a visit, the conversation is kept in the visitor’s browser session storage so it survives moving between pages; it disappears when the browser tab is closed.

= Do I need an app on my phone? =

No. You open your ChatBell account once in your phone’s browser and allow notifications. On an iPhone you first add the page to your home screen.

= Does the plugin slow down my website? =

The plugin adds one small script that loads asynchronously after your page. The chat window itself is loaded only when a visitor taps the chat button.

= What happens when I delete the plugin? =

The stored key is deleted. Your ChatBell account and its conversations are not affected; you manage or cancel them in your account.

== Screenshots ==

1. The chat window on a website: a person from the team answers under her first name.
2. Answering in the ChatBell account at the computer, with saved replies.
3. The same conversation view on the phone.

== Changelog ==

= 1.2.1 =
* The price is shown with its currencies on the settings page and at the top of the description.

= 1.2.0 =
* The settings page is available in German, French, Italian, Spanish, Portuguese and Russian.
* The texts can now be translated on translate.wordpress.org.

= 1.1.4 =
* New name in the plugin directory: “iweb4u Human Live Chat”. The service and the settings page are still called ChatBell.

= 1.1.3 =
* readme: the optional assistant is available and described, including the external service it uses. No change to the plugin code.

= 1.1.2 =
* Shorter name in the plugin directory: “ChatBell – Live Chat with Real People”.
* Tested with WordPress 7.2.

= 1.1.1 =
* The chat script is loaded with the plugin version in its address, so browsers fetch it anew after an update.

= 1.1.0 =
* New name and description in the plugin directory.
* Settings page: “Try free for 30 days” for sites without a ChatBell account yet.
* The chat script is now loaded through WordPress (wp_enqueue_script), asynchronously in the footer.
* readme: section “External services”, frequently asked questions, screenshots.
* Tested with WordPress 7.1.

= 1.0.1 =
* Clearer hints where to find the key (ChatBell account or agency panel).

= 1.0.0 =
* First version.

== Upgrade Notice ==

= 1.2.1 =
Clearer price information. Your key stays as it is.

= 1.2.0 =
Settings page in six more languages. Your key stays as it is.

= 1.1.4 =
New name in the plugin directory. Your key stays as it is.

= 1.1.3 =
Updated description only. Your key stays as it is.

= 1.1.2 =
New name, tested with WordPress 7.2. Your key stays as it is.

= 1.1.1 =
Small technical update. Your key stays as it is.

= 1.1.0 =
The chat script is now loaded through WordPress. Your key stays as it is.
