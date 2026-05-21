<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Http\Resources\WebsiteResource;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientController extends Controller
{
    
    public function index(): AnonymousResourceCollection
    {
        $clients = Client::orderBy('email')->get();

        return ClientResource::collection($clients);
    }

    public function websites(Client $client): AnonymousResourceCollection
    {
        $websites = $client->websites()->orderBy('url')->get();

        return WebsiteResource::collection($websites);
    }
}
