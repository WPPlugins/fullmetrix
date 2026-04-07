<?php
defined('ABSPATH') || exit;

class Fullmetrix_Admin {

    public static function add_menu() {
        add_submenu_page(
            'woocommerce',
            __('Fullmetrix', 'fullmetrix'),
            __('Fullmetrix', 'fullmetrix'),
            'manage_woocommerce',
            'fullmetrix',
            array(__CLASS__, 'render_settings_page')
        );
    }

    public static function register_settings() {
        register_setting('fullmetrix_settings', 'fullmetrix_connection_code', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ));
    }

    public static function render_settings_page() {
        $connection_code = get_option('fullmetrix_connection_code', '');
        $is_registered = get_option('fullmetrix_registered', false);
        $message = '';
        $message_type = '';

        if (isset($_POST['fullmetrix_save_code']) && check_admin_referer('fullmetrix_save_code_action')) {
            $new_code = isset($_POST['fullmetrix_connection_code']) ? sanitize_text_field(wp_unslash($_POST['fullmetrix_connection_code'])) : '';

            if (empty($new_code)) {
                $message = __('Please enter a connection code.', 'fullmetrix');
                $message_type = 'error';
            } elseif (!self::validate_code_format($new_code)) {
                $message = __('Invalid code format. The code must be in FMTX-XXXX-XXXX-XXXX format.', 'fullmetrix');
                $message_type = 'error';
            } else {
                update_option('fullmetrix_connection_code', $new_code);
                $connection_code = $new_code;

                $result = Fullmetrix_API::register_with_fullmetrix();

                if ($result === true) {
                    $is_registered = true;
                    $message = __('Connection successful! Your store is now connected to Fullmetrix.', 'fullmetrix');
                    $message_type = 'success';
                } else {
                    $message = $result;
                    $message_type = 'error';
                }
            }
        }

        if (isset($_POST['fullmetrix_disconnect']) && check_admin_referer('fullmetrix_disconnect_action')) {
            delete_option('fullmetrix_connection_code');
            delete_option('fullmetrix_connection_secret');
            update_option('fullmetrix_registered', false);
            delete_option('fullmetrix_webhooks_enabled');
            delete_option('fullmetrix_last_sync');
            delete_option('fullmetrix_export_count');
            delete_transient('fullmetrix_sync_in_progress');
            $connection_code = '';
            $is_registered = false;
            $message = __('Successfully disconnected.', 'fullmetrix');
            $message_type = 'success';
        }

        $current_tab = isset($_GET['tab']) ? sanitize_text_field(wp_unslash($_GET['tab'])) : 'connection';

        ?>
        <div class="wrap fullmetrix-settings">
            <h1><?php echo esc_html__('Fullmetrix', 'fullmetrix'); ?></h1>

            <?php if ($message): ?>
                <div class="notice notice-<?php echo esc_attr($message_type); ?> is-dismissible">
                    <p><?php echo esc_html($message); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($is_registered): ?>
                <nav class="fullmetrix-tabs">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=fullmetrix&tab=connection')); ?>"
                       class="fullmetrix-tab <?php echo esc_attr($current_tab === 'connection' ? 'fullmetrix-tab-active' : ''); ?>">
                        <?php echo esc_html__('Connection', 'fullmetrix'); ?>
                    </a>
                </nav>
            <?php endif; ?>

            <?php
            if (!$is_registered || $current_tab === 'connection') {
                self::render_connection_tab($connection_code, $is_registered);
            }
            ?>
        </div>
        <?php
    }

    private static function render_connection_tab($connection_code, $is_registered) {
        ?>
        <div class="fullmetrix-card">
            <?php if ($is_registered): ?>
                <div class="fullmetrix-status fullmetrix-status-connected">
                    <span class="fullmetrix-status-dot"></span>
                    <?php echo esc_html__('Connected to Fullmetrix', 'fullmetrix'); ?>
                </div>

                <p class="fullmetrix-info">
                    <?php echo esc_html__('Your store is connected and ready to sync orders with Fullmetrix.', 'fullmetrix'); ?>
                </p>

                <div class="fullmetrix-code-display">
                    <label><?php echo esc_html__('Connection code', 'fullmetrix'); ?></label>
                    <code><?php echo esc_html($connection_code); ?></code>
                </div>

                <form method="post" class="fullmetrix-disconnect-form">
                    <?php wp_nonce_field('fullmetrix_disconnect_action'); ?>
                    <button type="submit" name="fullmetrix_disconnect" class="button button-secondary">
                        <?php echo esc_html__('Disconnect', 'fullmetrix'); ?>
                    </button>
                </form>

            <?php else: ?>
                <div class="fullmetrix-status fullmetrix-status-disconnected">
                    <span class="fullmetrix-status-dot"></span>
                    <?php echo esc_html__('Not connected', 'fullmetrix'); ?>
                </div>

                <p class="fullmetrix-info">
                    <?php echo esc_html__('Enter the connection code provided by Fullmetrix to connect your store.', 'fullmetrix'); ?>
                </p>

                <form method="post" class="fullmetrix-connect-form">
                    <?php wp_nonce_field('fullmetrix_save_code_action'); ?>

                    <div class="fullmetrix-field">
                        <label for="fullmetrix_connection_code">
                            <?php echo esc_html__('Connection code', 'fullmetrix'); ?>
                        </label>
                        <input
                            type="text"
                            id="fullmetrix_connection_code"
                            name="fullmetrix_connection_code"
                            value="<?php echo esc_attr($connection_code); ?>"
                            placeholder="FMTX-XXXX-XXXX-XXXX"
                            class="regular-text fullmetrix-code-input"
                        />
                    </div>

                    <button type="submit" name="fullmetrix_save_code" class="button button-primary">
                        <?php echo esc_html__('Connect', 'fullmetrix'); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($is_registered): ?>
            <?php
            $sync_in_progress = get_transient('fullmetrix_sync_in_progress');
            $last_sync = get_option('fullmetrix_last_sync', null);
            $export_count = (int) get_option('fullmetrix_export_count', 0);
            ?>
            <div class="fullmetrix-card fullmetrix-sync-card">
                <h3><?php echo esc_html__('Sync activity', 'fullmetrix'); ?></h3>

                <?php if ($sync_in_progress): ?>
                    <div class="fullmetrix-sync-status fullmetrix-sync-active">
                        <span class="fullmetrix-sync-pulse"></span>
                        <span>
                            <?php
                            $started = isset($sync_in_progress['started_at']) ? (int) $sync_in_progress['started_at'] : time();
                            $elapsed = time() - $started;
                            $type_label = '';
                            if (isset($sync_in_progress['type'])) {
                                $type_label = $sync_in_progress['type'] === 'bulk' ? ' (full export)' : '';
                            }
                            echo esc_html(sprintf(
                                /* translators: %1$s: sync type label, %2$s: elapsed duration */
                                __('Sync in progress%1$s... (%2$s)', 'fullmetrix'),
                                $type_label,
                                self::format_duration($elapsed)
                            ));
                            ?>
                        </span>
                    </div>
                    <p class="fullmetrix-sync-hint">
                        <?php echo esc_html__('Fullmetrix is fetching your store data. This page refreshes automatically.', 'fullmetrix'); ?>
                    </p>

                <?php elseif ($last_sync && isset($last_sync['completed_at'])): ?>
                    <div class="fullmetrix-sync-status fullmetrix-sync-done">
                        <span class="dashicons dashicons-yes-alt"></span>
                        <span>
                            <?php
                            echo esc_html(sprintf(
                                /* translators: %s: time ago string */
                                __('Last sync: %s', 'fullmetrix'),
                                self::format_time_ago($last_sync['completed_at'])
                            )); ?>
                        </span>
                    </div>

                    <?php if (!empty($last_sync['type'])): ?>
                        <p class="fullmetrix-sync-type">
                            <?php
                            echo esc_html(sprintf(
                                /* translators: %s: sync mode name */
                                __('Mode: %s', 'fullmetrix'),
                                $last_sync['type'] === 'bulk' ? 'Full export' : 'Paginated export'
                            )); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($last_sync['entities']) && is_array($last_sync['entities'])): ?>
                        <div class="fullmetrix-sync-entities">
                            <?php foreach ($last_sync['entities'] as $entity_label => $count): ?>
                                <?php if ($count > 0): ?>
                                    <div class="fullmetrix-sync-entity">
                                        <span class="fullmetrix-sync-entity-count"><?php echo esc_html(number_format_i18n($count)); ?></span>
                                        <span class="fullmetrix-sync-entity-label"><?php echo esc_html($entity_label); ?></span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="fullmetrix-sync-status fullmetrix-sync-waiting">
                        <span class="dashicons dashicons-clock"></span>
                        <span><?php echo esc_html__('Waiting for first sync', 'fullmetrix'); ?></span>
                    </div>
                    <p class="fullmetrix-sync-hint">
                        <?php echo esc_html__('Start a sync from your Fullmetrix dashboard.', 'fullmetrix'); ?>
                    </p>
                <?php endif; ?>

                <?php if ($export_count > 0): ?>
                    <div class="fullmetrix-sync-meta">
                        <?php
                        echo esc_html(sprintf(
                            /* translators: %s: number of export requests */
                            __('%s export requests processed in total', 'fullmetrix'),
                            number_format_i18n($export_count)
                        )); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php
    }


    private static function validate_code_format($code) {
        return preg_match('/^FMTX-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$/', $code);
    }

    private static function format_time_ago($timestamp) {
        $diff = time() - (int) $timestamp;

        if ($diff < 60) {
            return __('just now', 'fullmetrix');
        }
        if ($diff < 3600) {
            $mins = (int) floor($diff / 60);
            /* translators: %d: number of minutes */
            return sprintf(__('%d min ago', 'fullmetrix'), $mins);
        }
        if ($diff < 86400) {
            $hours = (int) floor($diff / 3600);
            /* translators: %d: number of hours */
            return sprintf(__('%d h ago', 'fullmetrix'), $hours);
        }

        return date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $timestamp);
    }

    private static function format_duration($seconds) {
        $seconds = (int) $seconds;

        if ($seconds < 60) {
            /* translators: %d: number of seconds */
            return sprintf(__('%d sec', 'fullmetrix'), $seconds);
        }
        if ($seconds < 3600) {
            $mins = (int) floor($seconds / 60);
            $secs = $seconds % 60;
            /* translators: %1$d: minutes, %2$d: seconds */
            return sprintf(__('%1$d min %2$d sec', 'fullmetrix'), $mins, $secs);
        }

        $hours = (int) floor($seconds / 3600);
        $mins = (int) floor(($seconds % 3600) / 60);
        /* translators: %1$d: hours, %2$d: minutes */
        return sprintf(__('%1$d h %2$d min', 'fullmetrix'), $hours, $mins);
    }
}
