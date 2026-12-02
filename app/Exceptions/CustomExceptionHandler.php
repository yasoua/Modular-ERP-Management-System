<?php

namespace App\Exceptions;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Exception;

class CustomExceptionHandler extends Exception
{
    /*public function render($request, \Throwable $exception)
    {
        if ($exception instanceof TokenMismatchException) {
            return redirect()->route('login')->with('error', 'انتهت صلاحية الجلسة. اعد تسجيل الدخول مرة ثانية.');
        }

        return parent::render($request, $exception);
    }*/
}
