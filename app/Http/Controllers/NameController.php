<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    private function api($url, $params = [])
    {
        try {
            return Http::withHeaders([
                'x-client-id' => config('services.magyarnevek.client_id'),
                'x-api-key' => config('services.magyarnevek.api_key'),
            ])->timeout(10)->get('https://magyarnevek.hu/api/v1/' . $url, $params);
        } catch (ConnectionException $e) {
            return null;
        }
    }

    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $params = ['limit' => 20, 'fields' => 'sex'];

        if ($search != '') {
            $params['search'] = $search;
        }

        if ($request->page) {
            $params['pageToken'] = $request->page;
        }

        $response = $this->api('names', $params);
        $error = null;

        if ($response == null || $response->failed()) {
            $error = 'Nem sikerült lekérni az adatokat az API-tól. Próbáld újra később!';
        }

        return view('index', [
            'names' => $response ? ($response->json('data') ?? []) : [],
            'next' => $response ? $response->json('nextPageToken') : null,
            'search' => $search,
            'error' => $error,
        ]);
    }

    public function show($name)
    {
        $response = $this->api('names/' . rawurlencode($name), ['fields' => '*']);

        if ($response == null) {
            return redirect()->route('index')->with('error', 'Nem sikerült kapcsolódni az API-hoz.');
        }

        if ($response->failed()) {
            return redirect()->route('index')->with('error', 'A(z) „' . $name . '” név nem található.');
        }

        $namedays = $this->api('namedays/' . rawurlencode($name));

        $stats = [];
        $old = $this->api('stats', ['name' => $name]);
        $new = $this->api('stats', ['name' => $name, 'year' => '2014-' . date('Y')]);

        foreach ([$old, $new] as $part) {
            if ($part && $part->successful()) {
                foreach ($part->json('data') ?? [] as $row) {
                    $stats[$row['year']] = $row;
                }
            }
        }

        return view('show', [
            'name' => $response->json(),
            'namedays' => $namedays ? ($namedays->json('dates') ?? []) : [],
            'stats' => array_values($stats),
        ]);
    }
}
