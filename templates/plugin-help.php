<?php

$tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'getting_started';

$title = sprintf( __( 'Welcome to Wicket Private Content %s', 'wppcp' ), WPPCP_VERSION ) ;
$desc = __( 'Thank you for choosing Wicket Private Content.','wppcp');
$desc .= " <a href='https://github.com/industrialdev/wicket-wp-private-content' target='_blank'>".__('Documentation','wppcp')."</a>";

?>

<div class="wrap about-wrap">
	<h1><?php echo esc_html($title); ?></h1>
	<div class="about-text">
		<?php echo wp_kses_post($desc); ?>
	</div>

	<h2 class="nav-tab-wrapper">
		<a class="nav-tab <?php echo ($tab == 'getting_started') ? 'nav-tab-active' : '' ; ?>" href="<?php echo esc_url(admin_url( 'admin.php?page=wppcp-help&tab=getting_started' )); ?>">
			<?php _e( 'Getting Started', 'wppcp' ); ?>
		</a>
		<a class="nav-tab <?php echo ($tab == 'support_docs') ? 'nav-tab-active' : '' ; ?>" href="<?php echo esc_url(admin_url( 'admin.php?page=wppcp-help&tab=support_docs' )); ?>">
			<?php _e( 'Documentation and Support', 'wppcp' ); ?>
		</a>
		
		
	</h2>

	<?php if($tab == 'getting_started'){ ?> 
	<div class="wpexpert-help-tab">
		<div class="feature-section">

			
			<h2><?php _e( 'Private Content Shortcodes', 'wppcp' );?></h2>

			<p><?php _e( 'First, enable the Private Content Module in the <b>General Settings</b> section. 
			This setting allows you to use the content restriction features of this plugin.', 'wppcp' ); ?></p>

			<div class="wpexpert-help-screenshot">
				<img src="<?php echo esc_url( WPPCP_PLUGIN_URL . 'images/docs/settings_1.png'); ?>" />
			</div>


			<h4><?php _e( 'Using Shortcodes', 'wppcp' );?></h4>
			<p><?php _e( 'You can use the private content shortcodes within any post, page or custom post type to restrict content. Place the
			restricted content within opening and closing shortcode tags. Change the shortcode and parameters based on 
			your requirements.', 'wppcp' );?></p>

			<div class="wpexpert-help-screenshot">
				<img src="<?php echo esc_url( WPPCP_PLUGIN_URL . 'images/docs/shortcodes_1.png'); ?>" class="wpexpert-help-screenshot"/>
			</div>

			<h4><?php _e( 'Features and Usage', 'wppcp' );?></h4>
			<p>
				<ul class="wpexpert-help-list">
					<li><a target="_blank" href="https://github.com/industrialdev/wicket-wp-private-content#readme"><?php  _e('Documentation', 'wppcp' );?></a></li>
					<li><a target="_blank" href="https://github.com/industrialdev/wicket-wp-private-content/blob/main/CHANGELOG.md"><?php  _e('Changelog', 'wppcp' );?></a></li>
				</ul>
			</p>

		</div>
		
	</div>
	<?php } ?>

	<?php if($tab == 'support_docs'){ ?>
	<div class="wpexpert-help-tab">

		<div class="feature-section">
			<h2><?php _e( 'Documentation', 'wppcp' );?></h2>

			<p style='text-align:center'>
				<?php _e( 'Documentation for this plugin is available at ', 'wppcp' ); ?>
				<a target="_blank" href="https://github.com/industrialdev/wicket-wp-private-content"><?php _e('GitHub','wppcp'); ?></a>.
			</p>

			<h2><?php _e( 'Support', 'wppcp' );?></h2>

			<p style='text-align:center'><?php _e('You can get support for this plugin at ','wppcp'); ?>
				<a target="_blank" href="https://github.com/industrialdev/wicket-wp-private-content/issues"><?php _e('GitHub Issues','wppcp');?></a>.
			</p>


		</div>
	</div>
	<?php } ?>

	

</div>
