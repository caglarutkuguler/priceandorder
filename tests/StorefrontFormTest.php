<?php
/**
 * Storefront form checks (priceandorder 2.1.7): theme form classes, field types, consent not
 * pre-ticked, field-level messages and their translations. Plain PHP, no shop.
 *
 *   php tests/StorefrontFormTest.php
 *
 * @author    MEG Venture <info@megventure.com>
 * @copyright 2007-2026 MEG Venture & Consulting Ltd.
 * @license   https://opensource.org/licenses/MIT MIT License
 */
if (!defined('_PS_VERSION_') && PHP_SAPI !== 'cli') {
    exit;
}
if (PHP_SAPI !== 'cli') {
    exit;
}

$root = dirname(__DIR__);
$fail = 0;

function sf_ok($cond, $label)
{
    global $fail;
    echo ($cond ? '  ok   ' : '  FAIL ') . $label . "\n";
    if (!$cond) {
        ++$fail;
    }
}

function sf_key($module, $source, $string)
{
    return strtolower('<{' . $module . '}prestashop>' . $source) . '_' . md5(preg_replace("/\\\\*'/", "\\'", $string));
}

$f = [];
$f['tpl'] = (string) @file_get_contents($root . '/' . 'views/templates/front/quoteform.tpl');
sf_ok($f['tpl'] !== '', 'file views/templates/front/quoteform.tpl');
$f['js'] = (string) @file_get_contents($root . '/' . 'views/js/front.js');
sf_ok($f['js'] !== '', 'file views/js/front.js');
$f['fc'] = (string) @file_get_contents($root . '/' . 'views/js/formcheck.js');
sf_ok($f['fc'] !== '', 'file views/js/formcheck.js');
$f['css'] = (string) @file_get_contents($root . '/' . 'views/css/front.css');
sf_ok($f['css'] !== '', 'file views/css/front.css');
$f['ctl'] = (string) @file_get_contents($root . '/' . 'controllers/front/quote.php');
sf_ok($f['ctl'] !== '', 'file controllers/front/quote.php');
$f['main'] = (string) @file_get_contents($root . '/' . 'priceandorder.php');
sf_ok($f['main'] !== '', 'file priceandorder.php');
sf_ok(strpos($f['tpl'], 'class="form-control"') !== false, 'theme form-control');
sf_ok(strpos($f['tpl'], 'form-check-input') !== false, 'theme checkbox/radio');
sf_ok(strpos($f['tpl'], 'po-submit btn btn-primary') !== false, 'theme button');
sf_ok(strpos($f['tpl'], 'novalidate') !== false, 'own messages instead of browser bubbles');
sf_ok(strpos($f['js'], 'FC.validate(form)') !== false, 'field checks before sending');
sf_ok(strpos($f['js'], 'FC.lock(submitButton') !== false, 'submit lock');
sf_ok(strpos($f['js'], 'FC.showErrors(form, data.errors)') !== false, 'server field errors under fields');
sf_ok(strpos($f['fc'], 'aria-invalid') !== false, 'field marked invalid');
sf_ok(strpos($f['fc'], '\'role\', \'alert\'') !== false, 'message announced');
sf_ok(strpos($f['ctl'], 'fieldError(\'email\'') !== false, 'server answers per field');
sf_ok(strpos($f['main'], 'priceandorder-formcheck') !== false, 'formcheck.js registered');
sf_ok(strpos($f['css'], '--po-accent') === false, 'no own accent colour');
sf_ok(strpos($f['css'], '#da0f00') === false, 'no fixed red');
sf_ok(strpos($f['css'], 'rem;') === false, 'no rem sizes');
sf_ok((bool) preg_match('/name="email"[^>]*\\n[^>]*inputmode="email" autocomplete="email"/', $f['tpl']), 'e-mail keyboard + autocomplete');
sf_ok((bool) preg_match('/name="phone"[^>]*inputmode="tel" autocomplete="tel"/', $f['tpl']), 'phone keyboard + autocomplete');
sf_ok((bool) preg_match('/<legend[^>]*>\\{l s=\'How urgent is this\\?\'/', $f['tpl']), 'urgency radios grouped with a legend');
sf_ok(!preg_match('/name="priceandorder_consent"[^>]*\\bchecked\\b/', $f['tpl']), 'consent not pre-ticked');

$strings = [
    ['quoteform', 'This field is required.'],
    ['quoteform', 'Please enter a valid phone number.'],
    ['quoteform', 'Please select an option.'],
    ['quoteform', 'Please describe the product you are looking for.'],
    ['quoteform', 'Please accept the Terms & Privacy Policy to continue.'],
    ['quote', 'Please describe the product you are looking for.'],
    ['quote', 'Please enter a valid e-mail address.'],
    ['quote', 'Please enter your name.'],
    ['quote', 'Please accept the Terms & Privacy Policy to continue.'],
];
// Translation files stop when _PS_VERSION_ is missing.
if (!defined('_PS_VERSION_')) {
    define('_PS_VERSION_', '8.0.0');
}
foreach (['tr', 'fr', 'es', 'de', 'it', 'nl', 'pl', 'pt'] as $iso) {
    $_MODULE = [];
    include $root . '/translations/' . $iso . '.php';
    $missing = [];
    foreach ($strings as $row) {
        if (!isset($_MODULE[sf_key('priceandorder', $row[0], $row[1])])) {
            $missing[] = $row[1];
        }
    }
    sf_ok(!$missing, $iso . ': new storefront texts translated' . ($missing ? ' (missing: ' . implode(' | ', $missing) . ')' : ''));
}

echo "\n" . ($fail === 0 ? "OK - all passed\n" : "$fail FAILED\n");
exit($fail === 0 ? 0 : 1);
