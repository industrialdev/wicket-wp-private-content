<div id="wppcp-welcome-panel">
	<div id="wppcp-welcome-header-panel">
		<h1 id="wppcp-welcome-main-header"><?php _e('Welcome to Wicket Private Content','wppcp'); ?></h1>
		<div id="wppcp-welcome-sub-header">
			<?php _e('Restrict posts, pages, products and custom post types by user role.','wppcp'); ?><br/>
			<?php _e('Thank you for choosing Wicket Private Content.','wppcp'); ?>
		</div>
	</div>

	<div id="wppcp-welcome-guide-panel">
		<div id="wppcp-welcome-first-restriction">
			<a href="<?php echo esc_url(admin_url('post-new.php')); ?>"><?php _e('Protect Your First Post','wppcp'); ?></a>
		</div>
		<div id="wppcp-welcome-read-docs">
			<a href="https://github.com/industrialdev/wicket-wp-private-content"><?php _e('Read Documentation','wppcp'); ?></a>
		</div>
		<div class='wppcp-clear'></div>
	</div>

	<div id="wppcp-welcome-features-panel">
		<div id="wppcp-welcome-features-main-header">
			<?php _e('Features','wppcp'); ?>
		</div>
		<div id="wppcp-welcome-features-sub-header">
			<?php _e('Protect your important site content from guests, members, selected user roles or a group of selected users.','wppcp'); ?>
		</div>
		<div id="wppcp-welcome-features-list">
			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/content-restrictions.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Post / Page / CPT Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Easily add protection rules to posts, pages and custom post types based on different user types.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>
			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/menu.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Menu Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Protect menu items based on different user types to create conditional menus.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>
			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/widget.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Widget Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Easily add protection to all built-in and custom WordPress widgets based on different user types.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>
			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/search.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Search Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Protect search results from different user levels.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>

			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/attachment.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Attachment Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Attach files to posts, pages and custom post types and restrict them by user level. Direct access to attachments is restricted.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>
			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url(WPPCP_PLUGIN_URL . 'images/docs/password.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Site Password Protection','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('Protect your entire site with a single password and allow access only for users with a valid password.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>

			<div class="wppcp-welcome-feature">
				<div class="wppcp-welcome-feature-left">
					<img src="<?php echo esc_url( WPPCP_PLUGIN_URL . 'images/docs/private_page.png'); ?>" />
				</div>
				<div class="wppcp-welcome-feature-right">
					<div class="wppcp-welcome-feature-header">
						<?php _e('Private Page','wppcp'); ?>
					</div>
					<div class="wppcp-welcome-feature-text">
						<?php _e('A private page with personalized content for each user.','wppcp'); ?>
					</div>
					<div class='wppcp-clear'></div>
				</div>
				<div class='wppcp-clear'></div>
			</div>

			<div class='wppcp-clear'></div>
			<div class='wppcp-welcome-all-features'>
				<a href="https://github.com/industrialdev/wicket-wp-private-content" target="_blank"><?php _e('Documentation','wppcp'); ?></a>
			</div>
		</div>
	</div>
</div>
