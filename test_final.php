<?php
define('LARAVEL_START', microtime(true));
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$tests = [
    '/admin/login'                  => 'Login Page',
    '/admin/officials'              => 'Officials',
    '/admin/officials/create'       => 'Officials Create',
    '/admin/posts'                  => 'Posts',
    '/admin/posts/create'           => 'Posts Create',
    '/admin/agendas/create'         => 'Agendas Create',
    '/admin/announcements/create'   => 'Announcements Create',
    '/admin/galleries/create'       => 'Galleries Create',
    '/admin/documents/create'       => 'Documents Create',
    '/admin/village-potentials/create' => 'Potentials Create',
    '/admin/post-categories/create' => 'Categories Create',
    '/admin/pages'                  => 'Pages',
    '/admin/messages'               => 'Messages',
    '/admin/users/create'           => 'Users Create',
    '/admin/pengaturan-desa'        => 'Pengaturan',
    // Public pages
    '/'                             => 'Beranda',
    '/informasi/berita'             => 'Berita',
    '/kontak'                       => 'Kontak',
    '/potensi-desa'                 => 'Potensi',
    '/galeri'                       => 'Galeri',
    '/dokumen'                      => 'Dokumen',
];

$pass = 0; $fail = 0;
foreach ($tests as $path => $name) {
    $req  = Illuminate\Http\Request::create($path, 'GET');
    $resp = $kernel->handle($req);
    $code = $resp->getStatusCode();
    $ok   = in_array($code, [200, 302]);
    $ok ? $pass++ : $fail++;
    echo ($ok ? '✓' : '✗') . sprintf(' %-28s HTTP %d', $name, $code);
    if (!$ok) {
        $err = preg_replace('/\s+/', ' ', strip_tags($resp->getContent()));
        echo "\n  → ERROR: " . substr($err, 50, 250);
    }
    echo "\n";
}
echo "\n" . ($fail === 0 ? "🎉 SEMUA $pass LULUS!" : "✓ $pass lulus  ✗ $fail GAGAL") . "\n";
