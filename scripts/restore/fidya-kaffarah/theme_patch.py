#!/usr/bin/env python3
"""Fidya/Kaffarah restore: theme part. Puts back the pre-D-048 Fidyah & Kaffarah lines (commit 7322059^)
into the CURRENT theme by anchor, so later work is kept. --dry-run lists, --apply writes (.rfk-bak copies).
Usage: python theme_patch.py --dry-run|--apply [repo_root]"""
import sys, os, shutil
mode = sys.argv[1] if len(sys.argv) > 1 else '--dry-run'
root = sys.argv[2] if len(sys.argv) > 2 else os.path.abspath(os.path.join(os.path.dirname(__file__), '../../..'))
T = os.path.join(root, 'wp-content/themes/daan-custom')
FK_MENU = "                                    array( 'Fidyah & Kaffarah: not accepted', '/fidya/' ), // D-039\n"
FK_FOOT = "                        <li><a href=\"<?php echo esc_url( home_url( '/fidya/' ) ); ?>\">Fidyah &amp; Kaffarah: not accepted</a></li>\n"
FK_QA = "                array( 'Fidyah & Kaffarah', 'Fidyah & Kaffarah: not accepted · read the rules', '/fidya/', 'linear-gradient(135deg, #8B5CF6, #7C3AED)', 1 ),\n"
FK_CAMP = "                array( 'Fidyah & Kaffarah', 'Fidyah & Kaffarah: not accepted. Read our update and the rules.', '/images/extra-2.jpg', '/fidya/', '/fidya/', $fk_paused ? 'Read the rules' : 'Learn more' ),\n"
# (file, kind, anchor, text, already-present marker)
OPS = [
 ('header.php', 'after_line', "array( 'Bank Interest → Ration Kit', '/product/ration-kit-interest-money/' ),", FK_MENU, "'Fidyah & Kaffarah: not accepted', '/fidya/'"),
 ('footer.php', 'after_line', ">Give to Charity</a></li>", FK_FOOT, "Fidyah &amp; Kaffarah: not accepted"),
 ('front-page.php', 'after_line', "'/where-most-needed/', 'linear-gradient(135deg, #F97316, #EA580C)', 5 ),", FK_QA, "Fidyah & Kaffarah: not accepted · read the rules"),
 ('front-page.php', 'after_line', "'/winter-appeal/', '/donate/?cause=winter-appeal', 'Donate' ),", FK_CAMP, "Fidyah & Kaffarah: not accepted. Read our update"),
 ('inc/snippets.php', 'replace', "'Winter Appeal', 'Where Most Needed', 'General' );", "'Winter Appeal', 'Where Most Needed', 'Fidyah & Kaffarah', 'General' );", "'Where Most Needed', 'Fidyah & Kaffarah', 'General'"),
 ('inc/snippets.php', 'replace', "'Winter Appeal', 'Where Most Needed' ); // D-048", "'Winter Appeal', 'Where Most Needed', 'Fidyah & Kaffarah' ); // D-048 (Fidyah & Kaffarah restored; hidden while the hold is on)", "'Where Most Needed', 'Fidyah & Kaffarah' ); // D-048"),
 ('inc/d048.php', 'replace', "'fitrana-ration-kit', 'fidyah-kaffarah', 'fidya-and-kaffara', 'sadqah' );", "'fitrana-ration-kit', 'sadqah' );", "'fitrana-ration-kit', 'sadqah' );"),
 ('inc/d048.php', 'replace', "fitrana-ration-kit|fidyah-kaffarah|fidya-and-kaffara|sadqah)", "fitrana-ration-kit|sadqah)", "fitrana-ration-kit|sadqah)"),
 ('inc/d048.php', 'replace', "REGEXP 'zakat|sadaq|sadqa|fidy|fidya|kaffar|fitra|eid gift'", "REGEXP 'zakat|sadaq|sadqa|fitra|eid gift'", "REGEXP 'zakat|sadaq|sadqa|fitra|eid gift'"),
 ('inc/d047-guard.php', 'replace', "sadaqah-jariyah|fidya|kaffarah|eid-gifts|product/(?:zakat|sadaqah|sadaqah-jariyah|fidyah-kaffarah|fitrana-ration-kit)", "sadaqah-jariyah|eid-gifts|product/(?:zakat|sadaqah|sadaqah-jariyah|fitrana-ration-kit)", "sadaqah-jariyah|eid-gifts|product/(?:zakat|sadaqah|sadaqah-jariyah|fitrana-ration-kit)"),
 ('inc/d047-guard.php', 'replace', "(zakat|sadaqah|sadqa|fidyah?|kaffarah?|fitrana|eid gifts?)", "(zakat|sadaqah|sadqa|fitrana|eid gifts?)", "(zakat|sadaqah|sadqa|fitrana|eid gifts?)"),
]
bad = 0; changed = set()
for f, kind, anchor, text, marker in OPS:
    p = os.path.join(T, f); s = open(p, encoding='utf-8', newline='').read()
    if marker in s:
        print(f'SKIP  {f}: already restored'); continue
    n = s.count(anchor)
    if n != 1:
        print(f'FAIL  {f}: anchor found {n}x -> fix by hand from `git show 7322059^:wp-content/themes/daan-custom/{f}`'); bad += 1; continue
    if kind == 'after_line':
        i = s.index(anchor); j = s.index('\n', i) + 1; s2 = s[:j] + text + s[j:]
    else:
        s2 = s.replace(anchor, text)
    print(f'{"WOULD" if mode != "--apply" else "DONE "} {f}: {text.strip()[:110]}')
    if mode == '--apply':
        if f not in changed: shutil.copy2(p, p + '.rfk-bak')
        open(p, 'w', encoding='utf-8', newline='').write(s2); changed.add(f)
print('changed files:', ' '.join(sorted(changed)) if changed else '(none)')
sys.exit(1 if bad else 0)
