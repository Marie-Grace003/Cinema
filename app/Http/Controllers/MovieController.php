<!-- app/Http/Controllers/MovieController.php -->
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        // Dans un vrai projet, vous récupéreriez ces données depuis une API ou une base de données
        $movies = [
            [
                'id' => 1,
                'title' => 'Film 1',
                'poster_url' => 'https://images.pexels.com/photos/1141853/pexels-photo-1141853.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 2,
                'title' => 'Film 2',
                'poster_url' => 'https://images.pexels.com/photos/1258865/pexels-photo-1258865.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 3,
                'title' => 'Film 3',
                'poster_url' => 'https://images.pexels.com/photos/808466/pexels-photo-808466.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 4,
                'title' => 'Film 4',
                'poster_url' => 'https://images.pexels.com/photos/1394841/pexels-photo-1394841.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 5,
                'title' => 'Film 5',
                'poster_url' => 'https://images.pexels.com/photos/969679/pexels-photo-969679.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 6,
                'title' => 'Film 6',
                'poster_url' => 'https://images.pexels.com/photos/1834400/pexels-photo-1834400.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 7,
                'title' => 'Film 7',
                'poster_url' => 'https://images.pexels.com/photos/1415268/pexels-photo-1415268.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 8,
                'title' => 'Film 8',
                'poster_url' => 'https://images.pexels.com/photos/135018/pexels-photo-135018.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
            [
                'id' => 9,
                'title' => 'Film 9',
                'poster_url' => 'https://images.pexels.com/photos/1175135/pexels-photo-1175135.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260',
            ],
        ];

        return view('public.accueil', compact('movies'));
    }
}
