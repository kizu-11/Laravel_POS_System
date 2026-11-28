<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('pos:about', function (): void {
    $this->info('Laravel POS: product, customer, staff, and sales management.');
})->purpose('Display a short description of the POS application');
