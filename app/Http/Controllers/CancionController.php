<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class CancionController extends Controller
{
    public function index()
    {
        try {
            $response = Http::get('http://127.0.0.1:8000/api/songs');
            $jsonResponse = $response->successful() ? $response->json() : [];
            $songs = $jsonResponse['data'] ?? [];
        } catch (\Exception $e) {
            $songs = [];
        }

        $apiUrl = 'http://127.0.0.1:8000';

        $normalizeUrl = function (?string $url) use ($apiUrl): string {
            if (!$url) return '';
            if (str_starts_with($url, 'http')) {
                $url = str_replace(['http://localhost/', 'https://localhost/'], $apiUrl . '/', $url);
                return str_replace(['http://localhost:8000/', 'https://localhost:8000/'], $apiUrl . '/', $url);
            }
            return $apiUrl . '/' . ltrim($url, '/');
        };

        $mappedSongs = collect($songs)->map(function ($song) use ($normalizeUrl) {
            $songObj = (object) $song;

            if (isset($songObj->audio_url)) {
                $songObj->audio_url = $normalizeUrl($songObj->audio_url);
            }
            if (isset($songObj->file_path)) {
                $songObj->file_path = $normalizeUrl($songObj->file_path);
            }

            if (isset($songObj->album)) {
                $albumObj = is_array($songObj->album) ? (object) $songObj->album : $songObj->album;

                if (isset($albumObj->cover_url)) {
                    $albumObj->cover_url = $normalizeUrl($albumObj->cover_url);
                }

                if (isset($albumObj->artist)) {
                    $albumObj->artist = is_array($albumObj->artist) ? (object) $albumObj->artist : $albumObj->artist;
                }

                if (isset($albumObj->genre)) {
                    $albumObj->genre = is_array($albumObj->genre) ? (object) $albumObj->genre : $albumObj->genre;
                }

                if (!isset($albumObj->release_year) && !empty($albumObj->release_date)) {
                    $albumObj->release_year = substr($albumObj->release_date, 0, 4);
                }

                $songObj->album = $albumObj;
            }

            return $songObj;
        });

        $recentSongs = $mappedSongs;
        $trendingSongs = $mappedSongs;
        $forYouSongs = $mappedSongs;
        $discoveryGenre = $mappedSongs;
        $discoveryArtist = $mappedSongs;

        return view('home', compact('recentSongs', 'trendingSongs', 'forYouSongs', 'discoveryGenre', 'discoveryArtist'));
    }
}
