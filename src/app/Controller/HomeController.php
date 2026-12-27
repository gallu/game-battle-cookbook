<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class HomeController extends BaseController
{
    public function index(Request $request, Response $response, mixed $args): Response
    {
        // いったんデータはなし
        $context = [
        ];
        // 出力
        return $this->write($response, 'index.twig', $context);
    }
}
