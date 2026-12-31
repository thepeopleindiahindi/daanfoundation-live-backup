# mPDF for the receipts (D-120)

Server folder, outside the web: `~/domains/daanfoundation.in/daan-lib/` (`mpdf/vendor` and `tmp`, mode 700). mPDF 8.4.0, licence GPL-2.0.
Install again: copy `composer.json` and `composer.lock` to `daan-lib/mpdf/`, then
`php -d disable_functions= /usr/local/bin/composer2 install --no-dev`, make `daan-lib/tmp` (chmod 700).
Fonts kept in `ttfonts`: DejaVuSansCondensed (+Bold), FreeSerif (+Bold), FreeSans (+Bold), XB Riyaz (+Bd), Pothana2000, Lohit-Kannada. The others were deleted.
