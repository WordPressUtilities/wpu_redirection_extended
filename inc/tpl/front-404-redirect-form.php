<?php
defined('ABSPATH') || die;

/* Minimal redirect-creation modal shown in the footer of 404 pages.
   Runs in WPURedirectionExtended::display_404_redirect_form() scope ($source, $suggestions, $pool and $this available).
   Styles and search behaviour live in assets/front-404-redirect-form.{css,js}. */

echo '<div id="wpu-redir-ext-404-modal" data-home="' . esc_url(untrailingslashit(home_url())) . '" data-label-results="' . esc_attr__('Results', 'wpu_redirection_extended') . '" data-no-results="' . esc_attr__('No results', 'wpu_redirection_extended') . '">';
echo '<button type="button" class="wpu-redir-ext-404__close" onclick="document.getElementById(\'wpu-redir-ext-404-modal\').remove()" aria-label="' . esc_attr__('Close', 'wpu_redirection_extended') . '">&times;</button>';
echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="wpu-redir-ext-404__form">';
echo '<input type="hidden" name="action" value="wpu_redir_ext_create_404" />';
echo wp_nonce_field('wpu_redir_ext_create_404', '_wpnonce', true, false);
echo '<strong class="wpu-redir-ext-404__title">' . esc_html__('Create a redirection', 'wpu_redirection_extended') . '</strong>';
echo '<input type="text" name="source" value="' . esc_attr($source) . '" readonly class="wpu-redir-ext-404__field" />';
echo '<input type="url" name="target" required placeholder="' . esc_attr__('Target URL', 'wpu_redirection_extended') . '" class="wpu-redir-ext-404__field" />';

if (!empty($pool)) {
    echo '<script type="application/json" id="wpu-redir-ext-404-pool">' . wp_json_encode($pool, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) . '</script>';
    echo '<div class="wpu-redir-ext-404__panel">';
    echo '<input type="search" class="wpu-redir-ext-404__search" autocomplete="off" placeholder="' . esc_attr__('Search a URL…', 'wpu_redirection_extended') . '" aria-label="' . esc_attr__('Search a URL…', 'wpu_redirection_extended') . '" />';
    echo '<div class="wpu-redir-ext-404__label">' . esc_html__('Suggestions', 'wpu_redirection_extended') . '</div>';
    echo '<div class="wpu-redir-ext-404__results" aria-live="polite">';
    foreach ($suggestions as $suggestion) {
        echo '<button type="button" class="wpu-redir-ext-404__suggestion" data-target="' . esc_url(home_url($suggestion['url'])) . '">' . esc_html($suggestion['url']) . '</button>';
    }
    echo '</div>';
    echo '</div>';
}

echo '<button type="submit" class="button button-primary wpu-redir-ext-404__submit">' . esc_html__('Redirect', 'wpu_redirection_extended') . '</button>';
echo '</form>';

echo '</div>';
