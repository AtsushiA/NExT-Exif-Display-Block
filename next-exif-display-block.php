<?php
/**
 * Plugin Name:       NExT Exif Display Block
 * Description:       ページ内の画像を指定して、その画像の Exif 情報（カメラ・レンズ・F値・シャッター速度など）を表示するブロックを追加します。
 * Version:           0.1.2
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            NExT-Season
 * Author URI:        https://next-season.net/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       next-exif-display-block
 *
 * @package NextExifDisplayBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセスされた場合は終了する.
}

require_once __DIR__ . '/includes/class-exif-formatter.php';
require_once __DIR__ . '/includes/class-exif-reader.php';

/**
 * ブロックを登録する。
 *
 * @return void
 */
function next_exif_display_block_init() {
	register_block_type( __DIR__ . '/build/' );
}
add_action( 'init', 'next_exif_display_block_init' );

/**
 * アップロード・サムネイル再生成時に、画像ファイルの Exif を先読みする。
 *
 * 閲覧者の最初の表示でファイル読み取りとキャッシュ書き込みが走らないようにするため.
 *
 * @param array<string, mixed> $metadata      添付ファイルのメタデータ.
 * @param int                  $attachment_id 添付ファイル ID.
 * @return array<string, mixed>
 */
function next_exif_display_block_prepare_cache( $metadata, $attachment_id ) {
	\NextExifDisplayBlock\Exif_Reader::prepare( (int) $attachment_id );
	return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'next_exif_display_block_prepare_cache', 20, 2 );

/**
 * 添付ファイルのメタデータ保存時に Exif キャッシュを更新する。
 *
 * 先読み済みならキャッシュを作り直し、それ以外（画像編集など）は破棄する.
 *
 * @param array<string, mixed> $data          添付ファイルのメタデータ.
 * @param int                  $attachment_id 添付ファイル ID.
 * @return array<string, mixed>
 */
function next_exif_display_block_flush_cache( $data, $attachment_id ) {
	\NextExifDisplayBlock\Exif_Reader::on_metadata_update( (int) $attachment_id, $data );
	return $data;
}
add_filter( 'wp_update_attachment_metadata', 'next_exif_display_block_flush_cache', 10, 2 );
