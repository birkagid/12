<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    private array $movies = [
        [
            'id' => 1,
            'title' => 'Интерстеллар',
            'year' => 2004,
            'director' => 'Кристофер Нолан',
            'description' => 'Эпическая научная фантастика 2014 года, девятая полнометражная работа режиссёра Кристофера Нолана.',
            'rating' => 8.7,
            'genre' => 'Фантастика',
            'duration' => '169 мин'
        ],
        [
            'id' => 2,
            'title' => '1+1',
            'year' => 2011,
            'director' => 'Оливье Накаш',
            'description' => 'Французская комедийная драма 2011 года, основанная на реальных событиях.',
            'rating' => 8.9,
            'genre' => 'Драма',
            'duration' => '112 мин'
        ],
        [
            'id' => 3,
            'title' => 'Побег из Шоушенка',
            'year' => 1994,
            'director' => 'Christopher Nolan',
            'description' => 'Американский фильм, основанный на повести Стивена Кинга «Рита Хейуорт и спасение из Шоушенка» из сборника «Четыре сезона».',
            'rating' => 9.1,
            'genre' => 'Драма',
            'duration' => '144 мин'
        ],
        [
            'id' => 4,
            'title' => 'Джентльмены',
            'year' => 2019,
            'director' => 'Гай Ричи',
            'description' => 'Фильм построен вокруг рассказа частного детектива Флетчера, который собирает компромат на Микки и его окружение для шантажа.',
            'rating' => 8.7,
            'genre' => 'Криминал',
            'duration' => '113 мин'
        ],
        [
            'id' => 5,
            'title' => 'Зеленая миля',
            'year' => 1999,
            'director' => 'Фрэнк Дарабонт',
            'description' => 'Действие происходит в 1932 году в тюрьме «Холодная гора».',
            'rating' => 8.9,
            'genre' => 'Драма',
            'duration' => '189 мин'
        ]
    ];

    #[Route('/movies', name: 'movie_index')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }

        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/random', name: 'movie_random')]
    public function random(): Response
    {
        $movies = $this->getMovies();
        $movie = $movies[array_rand($movies)];

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}
