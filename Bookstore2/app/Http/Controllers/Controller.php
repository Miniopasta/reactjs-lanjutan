<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Class Controller
 *
 * Base controller untuk semua controller lain.
 * Menyediakan fitur bawaan seperti middleware(), authorization, dan validasi.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Konstruktor dasar untuk mendukung penggunaan middleware
     * oleh semua controller turunan tanpa error.
     */
    public function __construct()
    {
        // Dibiarkan kosong — turunan bebas panggil $this->middleware()
        // di constructor mereka tanpa error.
    }
}
