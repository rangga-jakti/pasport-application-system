<?php
declare(strict_types=1);

require __DIR__ . '/../helpers/security.php';

$failures = 0;
function check(string $name, bool $ok): void
{
    global $failures;
    echo ($ok ? "PASS" : "FAIL") . " $name\n";
    if (!$ok) {
        $failures++;
    }
}

// CSRF: a fresh token validates, a wrong or missing one does not.
$token = csrf_token();
check('csrf token is long', strlen($token) >= 32);
check('csrf token validates', csrf_is_valid($token));
check('csrf wrong token rejected', !csrf_is_valid(str_repeat('0', 64)));
check('csrf missing token rejected', !csrf_is_valid(null));

// Escaping.
check('e() escapes html', e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;');
check('e() handles null', e(null) === '');

// Upload validation against real temporary files.
$png = tempnam(sys_get_temp_dir(), 'doc');
file_put_contents($png, base64_decode(
    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII='
));
$okFile = ['error' => UPLOAD_ERR_OK, 'size' => filesize($png), 'tmp_name' => $png, 'name' => 'ktp.png'];
check('png upload accepted', validate_document_upload($okFile) === null);

$evil = tempnam(sys_get_temp_dir(), 'doc');
file_put_contents($evil, "<?php echo 'x';");
$evilFile = ['error' => UPLOAD_ERR_OK, 'size' => filesize($evil), 'tmp_name' => $evil, 'name' => 'ktp.png'];
check('php disguised as png rejected', validate_document_upload($evilFile) !== null);

$bigFile = ['error' => UPLOAD_ERR_OK, 'size' => 99999999, 'tmp_name' => $png, 'name' => 'ktp.png'];
check('oversize upload rejected', validate_document_upload($bigFile) !== null);
check('missing upload rejected', validate_document_upload(['error' => UPLOAD_ERR_NO_FILE]) !== null);
unlink($png);
unlink($evil);

// Stored names are random and carry only the safe extension.
$name = random_document_name('application/pdf');
check('random name shape', (bool) preg_match('/^[0-9a-f]{32}\.pdf$/', $name));
check('random names differ', random_document_name('image/png') !== random_document_name('image/png'));

exit($failures === 0 ? 0 : 1);
