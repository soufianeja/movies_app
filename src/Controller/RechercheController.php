<?php

namespace App\Controller;
use App\Entity\Movie;
use App\Repository\CategoryRepository;
use App\Repository\MovieRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RechercheController extends AbstractController
{
    #[Route('/movie/search', name: 'app_movie_search', methods: ['GET'], priority: 2)]
    public function search(Request $request, CategoryRepository $categoryRepository, MovieRepository $movieRepository): Response
    {
        $query = $request->query->get('q');
        $movies = $movieRepository->findBySearchQuery($query);
            return $this->render('movie/index.html.twig', [
                'movies' => $movies,
                'categories' => $categoryRepository->findAll(),
            ]);
    }
    #[Route('/movie/filter', name: 'app_movie_filter', methods: ['GET'], priority: 2)]
    public function filter(Request $request,CategoryRepository $categoryRepository, MovieRepository $movieRepository): Response
    {
        $category = $request->query->get('category');
        $movies = $movieRepository->findByCategory($category);
            return $this->render('movie/index.html.twig', [
                'movies' => $movies,
                'categories' => $categoryRepository->findAll(),
            ]);
    }
    #[Route('/movie/sort', name: 'app_movie_sort', methods: ['GET'], priority: 2)]
    public function sort(Request $request, CategoryRepository $categoryRepository, MovieRepository $movieRepository): Response
    {
        $sort = $request->query->get('sort', 'title_asc');
        $sortOptions = [
            'title_asc' => ['m.title', 'ASC'],
            'title_desc' => ['m.title', 'DESC'],
            'year_asc' => ['m.year', 'ASC'],
            'year_desc' => ['m.year', 'DESC'],
        ];

        if (!array_key_exists($sort, $sortOptions)) {
            $sort = 'title_asc';
        }        $movies = $movieRepository->findBySort($sort);

        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
            'categories' => $categoryRepository->findAll(),
            'sort' => $sort, // ✅ AJOUT IMPORTANT
        ]);
    }
}
