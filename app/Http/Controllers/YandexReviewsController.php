<?php

namespace App\Http\Controllers;

use App\Services\YandexReviewsHtmlService;
use App\Http\Requests\FetchReviewsRequest;

class YandexReviewsController extends Controller
{
    public function fetch(FetchReviewsRequest $request, YandexReviewsHtmlService $service)
    {
        $url = $request->validated()['url'];
        $page = $request->validated()['page'];

        return response()->json($service->getReviewsPage($url, $page))
            ->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
