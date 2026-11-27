<?php
 
 namespace App\Http\Middleware;

 use Closure;
 use Illuminate\Http\Request;
 use Symfony\Component\HttpFoundation\Response;
 
 class Result
 {
     /**
      * Handle an incoming request.
      *
      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
      */
     public function handle(Request $request, Closure $next): Response
     {
         session()->flash('alert', 'Pastikan Anda telah menekan tombol "Selesaikan Ujian". Jika belum, kembali ke halaman hasil');

         return $next($request);
     }
 }
 