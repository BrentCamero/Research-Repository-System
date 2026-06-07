<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "============================================\n";
echo "   CURRENT TAGS IN DATABASE\n";
echo "============================================\n\n";

$tags = DB::table('tags')->orderBy('name')->get();

echo "Total Tags: " . count($tags) . "\n\n";

foreach($tags as $tag) {
    echo "- " . $tag->name . "\n";
}

echo "\n============================================\n";
?>
