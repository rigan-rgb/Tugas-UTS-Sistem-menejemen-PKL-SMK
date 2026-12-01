<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mencegah browser menyimpan halaman terautentikasi di cache.
 * Tanpa ini, tombol Back setelah logout menampilkan halaman lama
 * dengan token CSRF basi -> klik apa pun menghasilkan 419.
 */
class NoCache
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if (!$response instanceof BinaryFileResponse) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
        }
        return $response;
    }
}
