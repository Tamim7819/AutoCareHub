<?php
class ErrorController extends Controller
{
    public function show(int $code): void
    {
        $this->abort($code);
    }
}
