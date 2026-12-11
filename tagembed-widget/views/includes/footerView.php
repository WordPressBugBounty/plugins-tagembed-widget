<?php
if (!defined('ABSPATH')) :
	exit;
endif;
?>
<!--Start-- Upgrade Plan Overlay And Message-->
<div id="__tagembed__upgrade_plan_overlay" style="position:fixed;width:100%;height:100%;background:rgba(0,0,0,0.1);z-index:999;display:none;"></div>
<div id="__tagembed__plan_upgrade_message" class="__tagembed__plan_upgrade_message"></div>
<!--End-- Upgrade Plan Overlay And Message-->

<!--Start-- Call Tagembed Chat And Plugin Version Script After Login And Register-->
<?php if (!empty($__tagembed__user_details)) : ?>
	<script type="text/javascript">
		/*--Start-- Manage TaggChat Support Chat */
		var __tagembed__taggchat = {
			scriptUrl: 'https://taggchat.tagembed.com/widget.js',
			key: 'tb_fdc36451219d7b13d04c6b4c1c7be963',
			requested: false,
			authRetries: 0,
			lastAuthRetryAt: 0
		};
		/* Calls Made Before The Loader Boots Are Queued Here, The Loader Picks Up window.TaggChat.q */
		window.TaggChat = window.TaggChat || function() {
			(window.TaggChat.q = window.TaggChat.q || []).push([].slice.call(arguments));
		};
		window.addEventListener ? window.addEventListener("load", __tagembed__loadTaggChat, false) : window.attachEvent && window.attachEvent("onload", __tagembed__loadTaggChat);

		/* Fetches A Fresh Signed Ticket From The Server ( Empty String When It Is Not Available ) */
		function __tagembed__getTaggChatTicket() {
			let formData = new FormData();
			formData.append('action', 'tagembed_data');
			formData.append('__tagembed__ajax_call_nones', __tagembed__ajax_call_nones);
			formData.append('__tagembed__ajax_action', '__tagembed__get_and_manage_taggchat_setting');
			return fetch(__tagembed__ajax_url, {
				method: 'POST',
				headers: {
					'x-requested-with': 'XMLHttpRequest'
				},
				body: formData,
			}).then(response => {
				return response.json();
			}).then(response => {
				if (response.status == true && response.data && response.data.token)
					return String(response.data.token);
				return '';
			});
		}

		function __tagembed__loadTaggChat() {
			if (__tagembed__taggchat.requested)
				return;
			__tagembed__taggchat.requested = true;
			__tagembed__getTaggChatTicket().then(token => {
				if (token === '') {
					__tagembed__taggchat.requested = false; /* Let The Chat Button Try Again */
					return;
				}
				let script = document.createElement('script');
				script.src = __tagembed__taggchat.scriptUrl;
				script.async = true;
				script.setAttribute('data-key', __tagembed__taggchat.key);
				script.setAttribute('data-user', token);
				script.setAttribute('data-logged-in-only', '');
				document.body.appendChild(script);
			}).catch((error) => {
				__tagembed__taggchat.requested = false;
				console.log(error);
			});
		}

		/* Ticket Expired Or Rejected : Fetch A Fresh One And Log In Again. At Most 3 Tries In A Row
		   ( A Quiet Period Of 2 Minutes Resets The Count ), So A Bad Ticket Never Reloads The Chat In A Loop */
		window.addEventListener('taggchat:auth-error', function() {
			let now = Date.now();
			if (now - __tagembed__taggchat.lastAuthRetryAt > 120000)
				__tagembed__taggchat.authRetries = 0;
			if (__tagembed__taggchat.authRetries >= 3)
				return;
			__tagembed__taggchat.authRetries++;
			__tagembed__taggchat.lastAuthRetryAt = now;
			__tagembed__getTaggChatTicket().then(token => {
				if (token !== '' && typeof window.TaggChat === 'function')
					window.TaggChat('login', token);
			}).catch((error) => {
				console.log(error);
			});
		});
		/*--Start-- Open TaggChat Chat*/
		document.addEventListener('click', function(e) {
			if (e.target.closest('.__tagembed__chat_btn')) {
				e.preventDefault();
				__tagembed__loadTaggChat(); /* Boots The Chat If The First Ticket Request Failed */
				if (typeof window.TaggChat === 'function')
					window.TaggChat('show'); /* Queued Until The Chat Is Ready */
			}
		});
		/*--End-- Open TaggChat Chat*/
		/*--End-- Manage TaggChat Support Chat */
		/*--Start-- Manage Hide And Show plugin Upgrade Message*/
		window.addEventListener ? window.addEventListener("load", __tagembed__plugin_version, false) : window.attachEvent && window.attachEvent("onload", __tagembed__plugin_version);

		function __tagembed__plugin_version() {
			let __tagembed__toast = new TagembedToast;
			let formData = new FormData();
			formData.append('action', 'tagembed_data');
			formData.append('__tagembed__ajax_call_nones', __tagembed__ajax_call_nones);
			formData.append('__tagembed__ajax_action', '__tagembed__plugin_version');
			fetch(__tagembed__ajax_url, {
				method: 'POST',
				headers: {
					'x-requested-with': 'XMLHttpRequest',
				},
				body: formData,
			}).then(response => {
				return response.json()
			}).then(response => {
				if (response.status == true) {
					if (response.data.installedPluginVersion != response.data.livePluginVersion) {
						/* Built with DOM methods : the version string and the upgrade URL are
						   assigned as a text node and an attribute, never as markup. */
						let popupWrap = document.createElement("div");
						popupWrap.className = "__tagembed__popupwrap __tagembed__popup_md";
						let closeBtn = document.createElement("button");
						closeBtn.setAttribute("type", "button");
						closeBtn.className = "__tagembed__closebtn";
						closeBtn.addEventListener("click", __tagembed__hide_plugin_upgrade_message);
						let popupInn = document.createElement("div");
						popupInn.className = "__tagembed__popupinn";
						let header = document.createElement("div");
						header.className = "__tagembed__header";
						let heading = document.createElement("h2");
						heading.textContent = "Update Plugin For Free";
						header.appendChild(heading);
						let horizontalBorder = document.createElement("hr");
						horizontalBorder.className = "__tagembed__horizontaborder";
						let formBody = document.createElement("div");
						formBody.className = "__tagembed__formwbody";
						let formRow = document.createElement("div");
						formRow.className = "__tagembed__formwrow";
						let note = document.createElement("p");
						let noteLabel = document.createElement("strong");
						noteLabel.textContent = " Note : ";
						let versionLabel = document.createElement("strong");
						versionLabel.textContent = " " + response.data.livePluginVersion + " ";
						note.appendChild(noteLabel);
						note.appendChild(document.createTextNode(" There is a new version of Tagembed Widget available. "));
						note.appendChild(versionLabel);
						note.appendChild(document.createTextNode(" is a recommended Update For Performance Improvements. "));
						formRow.appendChild(note);
						formBody.appendChild(formRow);
						let btnWrap = document.createElement("div");
						btnWrap.className = "__tagembed__btnwrap text-center";
						let updateLink = document.createElement("a");
						updateLink.setAttribute("style", "background: #d63638;");
						updateLink.setAttribute("href", response.data.pluginUpgradeURL);
						updateLink.className = "__tagembed__okaybtn";
						updateLink.textContent = "Update Plugin";
						btnWrap.appendChild(updateLink);
						popupInn.appendChild(header);
						popupInn.appendChild(horizontalBorder);
						popupInn.appendChild(formBody);
						popupInn.appendChild(btnWrap);
						popupWrap.appendChild(closeBtn);
						popupWrap.appendChild(popupInn);
						document.getElementById("__tagembed__plugin_upgrade_message").replaceChildren(popupWrap);
					}
				} else {
					__tagembed__toast.danger({
						message: "Something went wrong. Please try after sometime",
						position: '__tagembed__is-top-right'
					});
				}
			}).catch((error) => {
				console.log(error);
				__tagembed__toast.danger({
					message: "Something went wrong. Please try after sometime",
					position: '__tagembed__is-top-right'
				});
			});
		}

		function __tagembed__hide_plugin_upgrade_message() {
			let __tagembed__plugin_upgrade_message = document.querySelector("#__tagembed__plugin_upgrade_message")
			__tagembed__plugin_upgrade_message.style.display = "none";
		}
		/*--End-- Manage Hide And Show plugin Upgrade Message*/
	</script>
<?php endif; ?>
<!--End-- Call Tagembed Chat And Plugin Version Script After Login And Register-->
</div>
</div>
<!--Start-- Manage Next And Back Button On All Pages  -->
<div id="__tagembed__next_and_back_link_main_section"></div>
<!--End-- Manage Next And Back Button On All Pages  -->
</div>
</div>
<!-- Other Default WordPress Css -->
<style>
	#footer-thankyou {
		font-style: normal !important;
	}
</style>
<?php if (4	!=	$__tagembed__active_menue_id) : ?>
	<style>
		body {
			min-height: auto !important;
		}
	</style>
<?php endif; ?>
<?php if (6	==	$__tagembed__active_menue_id) : ?>
	<script>
		/*--Start-- Manage Embed Accordion Section*/
		let __tagembed__accordionItem = document.getElementsByClassName('__tagembed__accordionItem');
		let __tagembed__accordionItemHeading = document.getElementsByClassName('__tagembed__accordionItemHeading');
		for (i = 0; i < __tagembed__accordionItemHeading.length; i++)
			__tagembed__accordionItemHeading[i].addEventListener('click', __tagembed__toggleAccodionSection, false);

		function __tagembed__toggleAccodionSection() {
			let __tagembed__accordionSectionClass = this.parentNode.className;
			for (i = 0; i < __tagembed__accordionItem.length; i++)
				__tagembed__accordionItem[i].className = '__tagembed__accordionItem __tagembed__close';
			if (__tagembed__accordionSectionClass == '__tagembed__accordionItem __tagembed__close')
				this.parentNode.className = '__tagembed__accordionItem __tagembed__open';
		}
		/*--End-- Manage Embed Accordion Section*/
	</script>
<?php endif; ?>
<script>
	/*--Start-- Manage And Generate Next And Back Link In Footer*/
	function __tagembed__manageNextAndBackButon() {
		let __tagembed__nextLink = null;
		let __tagembed__backLink = null;
		let __tagembed__nextAndBackLinkHtml = "";
		let __tagembed__next_and_back_link_main_section = document.querySelector("#__tagembed__next_and_back_link_main_section");
		__tagembed__next_and_back_link_main_section.innerHTML = "";
		let __tagembed__nextAndBackLinkSectionStyle = "block";
		let __tagembed__widgets_count = <?php echo wp_json_encode((string) $__tagembed__widgets_count); ?>;
		let __tagembed__active_menue_id = <?php echo wp_json_encode((string) $__tagembed__active_menue_id); ?>;
		if (__tagembed__widgets_count == 0) {
			__tagembed__nextAndBackLinkSectionStyle = "none";
		}
		switch (__tagembed__active_menue_id) {
			case "1":
				__tagembed__nextLink = "2";
				__tagembed__backLink = null;
				break;
			case "2":
				__tagembed__nextLink = "3";
				__tagembed__backLink = "1";
				__tagembed__nextAndBackLinkSectionStyle = "none"; /* Show In tagembed.feed.script.js */
				break;
			case "3":
				__tagembed__nextLink = "4";
				__tagembed__backLink = "2";
				break;
			case "4":
				__tagembed__nextLink = "5";
				__tagembed__backLink = "3";
				break;
			case "5":
				__tagembed__nextLink = "6";
				__tagembed__backLink = "4";
				break;
			case "6":
				__tagembed__nextLink = null;
				__tagembed__backLink = "5";
				break;
		}
		/* Manage Next And Back */
		if (__tagembed__nextLink != null || __tagembed__backLink != null) {
			__tagembed__nextAndBackLinkHtml = `${__tagembed__nextAndBackLinkHtml}<div class="__tagembed__foot_nextprevious" id="__tagembed__next_and_back_link_section" style="display:${__tagembed__nextAndBackLinkSectionStyle}">`;
			__tagembed__nextAndBackLinkHtml = `${__tagembed__nextAndBackLinkHtml}<div class="__tagembed__footnp_inn">`;
			if (__tagembed__backLink != null) {
				__tagembed__nextAndBackLinkHtml = `${__tagembed__nextAndBackLinkHtml}<button class="__tagembed__btn __tagembed__backbtn" onclick="__tagembed__menus(${__tagembed__backLink});"> <i class="fas fa-angle-left"></i> Back </button>`;
			}
			if (__tagembed__nextLink != null) {
				__tagembed__nextAndBackLinkHtml = `${__tagembed__nextAndBackLinkHtml}<button class="__tagembed__btn" onclick="__tagembed__menus(${__tagembed__nextLink});">Next <i class="fas fa-angle-right"></i> </button>`;
			}
			__tagembed__nextAndBackLinkHtml = `${__tagembed__nextAndBackLinkHtml}</div></div>`;
			__tagembed__next_and_back_link_main_section.innerHTML = __tagembed__nextAndBackLinkHtml;
		}
	}
	window.onload = __tagembed__manageNextAndBackButon();
	/*--End-- Manage And Generate Next And Back Link In Footer*/
</script>