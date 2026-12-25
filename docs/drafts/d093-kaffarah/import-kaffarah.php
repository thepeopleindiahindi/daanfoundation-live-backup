<?php
/**
 * D-093 one-command import (run by the EXECUTION window after E-1225-A is live).
 * Usage (public_html):  KF_DIR=~/d093-kaffarah KF_MODE=dry  wp --skip-plugins --skip-themes eval-file ~/d093-kaffarah/import-kaffarah.php
 *                       KF_MODE=apply  ... (creates/updates; articles stay DRAFT unless KF_PUBLISH=yes)
 * It does NOT touch /kaffarah/: that page body is in the theme (inc/page-content.php); E-1225-A handles it.
 * Idempotent: finds posts by slug; never changes an existing post's slug, title or Rank Math meta.
 */
$dir  = rtrim(getenv('KF_DIR') ?: __DIR__, '/');
$mode = getenv('KF_MODE') === 'apply' ? 'apply' : 'dry';
$pub  = getenv('KF_PUBLISH') === 'yes';
$m = json_decode(file_get_contents("$dir/manifest.json"), true);
if (!$m) { WP_CLI::error('manifest.json missing or invalid'); }

function kf_find($slug, $type) {
  $p = get_posts(['name'=>$slug,'post_type'=>$type,'post_status'=>'any','numberposts'=>1]);
  return $p ? $p[0] : null;
}
// 1) Kaffarah Terms page (new, noindex)
$t = $m['page_terms']; $body = file_get_contents("$dir/{$t['body_file']}");
$ex = kf_find($t['slug'], 'page');
WP_CLI::log(($ex ? "UPDATE" : "CREATE")." page /{$t['slug']}/");
if ($mode === 'apply') {
  $id = $ex ? wp_update_post(['ID'=>$ex->ID,'post_content'=>$body], true)
            : wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$t['title'],'post_name'=>$t['slug'],'post_content'=>$body], true);
  if (is_wp_error($id)) WP_CLI::error($id->get_error_message());
  update_post_meta($id, 'rank_math_robots', ['noindex']); // owner 2026-12-25: noindex,follow
}
// 2) Articles, in the category "Kaffarah" (slug kaffarah-articles; kept out of blog lists by the theme, inc/d093.php)
$cat = get_term_by('slug', 'kaffarah-articles', 'category');
WP_CLI::log($cat ? "category kaffarah-articles exists (id {$cat->term_id})" : "CREATE category Kaffarah (kaffarah-articles)");
$cat_id = $cat ? (int) $cat->term_id : 0;
if (!$cat && $mode === 'apply') {
  $r = wp_insert_term('Kaffarah', 'category', ['slug' => 'kaffarah-articles']);
  if (is_wp_error($r)) WP_CLI::error($r->get_error_message());
  $cat_id = (int) $r['term_id'];
}
foreach ($m['articles'] as $a) {
  $ex = kf_find($a['slug'], 'post');
  if ($ex) { WP_CLI::log("SKIP (exists, D-082) #{$a['no']} /{$a['slug']}/ id {$ex->ID}"); continue; }
  WP_CLI::log("CREATE #{$a['no']} /{$a['slug']}/ [".($pub?'publish':'draft')."] kw: {$a['focus_keyword']}");
  if ($mode !== 'apply') continue;
  $id = wp_insert_post(['post_type'=>'post','post_status'=>$pub?'publish':'draft','post_title'=>$a['title'],
        'post_name'=>$a['slug'],'post_content'=>file_get_contents("$dir/{$a['file']}"),'post_excerpt'=>$a['meta_description'],'post_category'=>[$cat_id]], true);
  if (is_wp_error($id)) { WP_CLI::warning($id->get_error_message()); continue; }
  update_post_meta($id, 'rank_math_title', $a['seo_title'].' %sep% %sitename%');
  update_post_meta($id, 'rank_math_description', $a['meta_description']);
  update_post_meta($id, 'rank_math_focus_keyword', $a['focus_keyword']);
}
WP_CLI::success("done ($mode)");
