<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        // Unggahan melebihi post_max_size: kembali ke form dengan pesan ramah (bukan halaman error)
        $this->renderable(function (PostTooLargeException $e, $request) {
            $pesan = 'Ukuran file terlalu besar. Batas: video 50 MB, file CSV 2 MB. Jika sudah di bawah batas, hubungi admin server untuk menaikkan batas upload (post_max_size).';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 413);
            }

            return redirect()->back()->with('error', $pesan);
        });
    }
}
