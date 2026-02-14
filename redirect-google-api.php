<?php
/**
 * Plugin Name: 重定向谷歌API
 * Plugin URI: https://xyuxf.com/
 * Description: 把谷歌API（字体和Ajax）重定向到中科大。
 * Version: 1.0.0
 * Author: 咸鱼先锋
 * Author URI: https://xyuxf.com/
 */

function hc_cdn_callback($buffer) {
    return str_replace('googleapis.com', 'lug.ustc.edu.cn', $buffer);
}
function hc_buffer_start() {
    ob_start("hc_cdn_callback");
}
function izt_buffer_end() {
    ob_end_flush();
}
add_action('init', 'hc_buffer_start');
add_action('shutdown', 'hc_buffer_end');

?>
