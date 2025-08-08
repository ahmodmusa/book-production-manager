<?php
// Settings Page for Stages and Paper Rules
if ( ! defined( 'ABSPATH' ) ) exit;



function bpm_render_settings_page() {
    // Card-style layout, sidebar
    ?>
    <style>
    .bpm-settings-wrap { display: flex; gap: 32px; }
    .bpm-settings-main { flex: 2; background: #fff; padding: 28px 36px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .bpm-settings-sidebar { flex: 1; background: #f9f9f9; padding: 24px 20px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); }
    .bpm-settings-main h2.nav-tab-wrapper { margin-top: 0; }
    .bpm-settings-main form { margin-top: 24px; }
    .bpm-settings-sidebar h3 { margin-top: 0; }
    </style>
    <div class="wrap bpm-settings-wrap">
      <div class="bpm-settings-main">
    <?php
    $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'stages';
    ?>
    <h1><?php _e('Book Production Manager Settings','book-production-manager'); ?></h1>
    <h2 class="nav-tab-wrapper">
        <a href="?page=bpm_settings&tab=stages" class="nav-tab <?php if($active_tab=='stages') echo 'nav-tab-active'; ?>"><?php _e('Stages','book-production-manager'); ?></a>
        <a href="?page=bpm_settings&tab=paper" class="nav-tab <?php if($active_tab=='paper') echo 'nav-tab-active'; ?>"><?php _e('Paper Rules','book-production-manager'); ?></a>
    </h2>
    <?php
    if($active_tab=='stages') bpm_settings_stages_tab();
    if($active_tab=='paper') bpm_settings_paper_tab();
    ?>
      </div>
      <div class="bpm-settings-sidebar">
        <h3><?php _e('About This Plugin','book-production-manager'); ?></h3>
        <p><?php _e('Book Production Manager streamlines book publishing workflows.','book-production-manager'); ?></p>
        <ul style="margin-bottom:1em;">
          <li>• <?php _e('Manage books, print orders, vendors, billing','book-production-manager'); ?></li>
          <li>• <?php _e('Customizable production stages','book-production-manager'); ?></li>
          <li>• <?php _e('Smart paper calculation','book-production-manager'); ?></li>
        </ul>
        <h3><?php _e('Help','book-production-manager'); ?></h3>
        <p><?php _e('For documentation or support, contact your developer or visit the plugin README.','book-production-manager'); ?></p>
      </div>
    </div>
    <?php
}

function bpm_settings_stages_tab() {
    // Stages CRUD (stored in options)
    $stages = get_option('bpm_stages', []);
    if(isset($_POST['bpm_save_stages'])) {
        check_admin_referer('bpm_save_stages');
        $stages = $_POST['bpm_stages'] ?? [];
        update_option('bpm_stages', $stages);
        echo '<div class="updated"><p>'.__('Stages updated','book-production-manager').'</p></div>';
    }
    ?>
    <form method="post">
    <?php wp_nonce_field('bpm_save_stages'); ?>
    <table class="wp-list-table widefat fixed striped">
        <thead><tr><th><?php _e('Stage Name'); ?></th><th><?php _e('Category'); ?></th><th><?php _e('Default Rate'); ?></th><th><?php _e('Notes'); ?></th><th></th></tr></thead>
        <tbody id="bpm_stages_rows">
        <?php foreach($stages as $i=>$stage): ?>
            <tr>
                <td><input type="text" name="bpm_stages[<?php echo $i; ?>][name]" value="<?php echo esc_attr($stage['name']); ?>" /></td>
                <td><select name="bpm_stages[<?php echo $i; ?>][category]">
                    <option value="pre" <?php selected($stage['category'],'pre'); ?>>Pre-production</option>
                    <option value="prod" <?php selected($stage['category'],'prod'); ?>>Production</option>
                </select></td>
                <td><input type="text" name="bpm_stages[<?php echo $i; ?>][rate]" value="<?php echo esc_attr($stage['rate']); ?>" /></td>
                <td><input type="text" name="bpm_stages[<?php echo $i; ?>][notes]" value="<?php echo esc_attr($stage['notes']); ?>" /></td>
                <td><button type="button" class="bpm-remove-stage">Remove</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="button" id="bpm-add-stage">Add Stage</button>
    <p><input type="submit" name="bpm_save_stages" class="button button-primary" value="<?php _e('Save Stages','book-production-manager'); ?>" /></p>
    </form>
    <script>
    jQuery(function($){
        $('#bpm-add-stage').on('click',function(){
            var i = $('#bpm_stages_rows tr').length;
            $('#bpm_stages_rows').append('<tr>'+
                '<td><input type="text" name="bpm_stages['+i+'][name]" /></td>'+
                '<td><select name="bpm_stages['+i+'][category]">'+
                    '<option value="pre">Pre-production</option>'+
                    '<option value="prod">Production</option>'+
                '</select></td>'+
                '<td><input type="text" name="bpm_stages['+i+'][rate]" /></td>'+
                '<td><input type="text" name="bpm_stages['+i+'][notes]" /></td>'+
                '<td><button type="button" class="bpm-remove-stage">Remove</button></td>'+
            '</tr>');
        });
        $('#bpm_stages_rows').on('click','.bpm-remove-stage',function(){
            $(this).closest('tr').remove();
        });
    });
    </script>
    <?php
}

function bpm_settings_paper_tab() {
    $paper = get_option('bpm_paper_rules', [
        'inner_rim_size'=>500,
        'pb_no_flap'=>3,
        'pb_flap'=>2,
        'hc_no_flap'=>3,
        'hc_flap'=>2,
        'jacket'=>2,
    ]);
    if(isset($_POST['bpm_save_paper'])) {
        check_admin_referer('bpm_save_paper');
        foreach($paper as $k=>$v) if(isset($_POST['bpm_paper'][$k])) $paper[$k]=intval($_POST['bpm_paper'][$k]);
        update_option('bpm_paper_rules', $paper);
        echo '<div class="updated"><p>'.__('Paper rules updated','book-production-manager').'</p></div>';
    }
    ?>
    <form method="post">
    <?php wp_nonce_field('bpm_save_paper'); ?>
    <table class="form-table">
        <tr><th><?php _e('Inner Paper: Sheets per Rim'); ?></th><td><input type="number" name="bpm_paper[inner_rim_size]" value="<?php echo esc_attr($paper['inner_rim_size']); ?>" min="1" /></td></tr>
        <tr><th colspan="2"><?php _e('Cover Paper Rules'); ?></th></tr>
        <tr><th><?php _e('Paperback (No Flap): Covers/Sheet'); ?></th><td><input type="number" name="bpm_paper[pb_no_flap]" value="<?php echo esc_attr($paper['pb_no_flap']); ?>" min="1" /></td></tr>
        <tr><th><?php _e('Paperback (Flap): Covers/Sheet'); ?></th><td><input type="number" name="bpm_paper[pb_flap]" value="<?php echo esc_attr($paper['pb_flap']); ?>" min="1" /></td></tr>
        <tr><th><?php _e('Hardcover (No Flap): Covers/Sheet'); ?></th><td><input type="number" name="bpm_paper[hc_no_flap]" value="<?php echo esc_attr($paper['hc_no_flap']); ?>" min="1" /></td></tr>
        <tr><th><?php _e('Hardcover (Flap): Covers/Sheet'); ?></th><td><input type="number" name="bpm_paper[hc_flap]" value="<?php echo esc_attr($paper['hc_flap']); ?>" min="1" /></td></tr>
        <tr><th><?php _e('Jacket: Covers/Sheet'); ?></th><td><input type="number" name="bpm_paper[jacket]" value="<?php echo esc_attr($paper['jacket']); ?>" min="1" /></td></tr>
    </table>
    <p><input type="submit" name="bpm_save_paper" class="button button-primary" value="<?php _e('Save Paper Rules','book-production-manager'); ?>" /></p>
    </form>
    <?php
}
