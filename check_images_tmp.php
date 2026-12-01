<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cars = App\Car::orderByDesc('id')->get(['id','title','image']);
foreach ($cars as $car) {
    $count = App\CarImage::where('car_id', $car->id)->count();
    echo $car->id . " | " . $car->title . " | images=" . $count . PHP_EOL;
}
