<?php
declare(strict_types=1);

namespace App\Controller;

final class DefaultController extends AppController
{
    public function index(): void
    {
        $this->render('home', [
            'pageTitle' => 'Panel główny | SkinHarmony',
            'userName' => 'Aniu',
            'skinScore' => 84,
            'skinStatus' => 'Stabilna z lekką wrażliwością',
            'activeProductsCount' => 18,
            'openedThisMonthCount' => 3,
            'paoAlertDaysLeft' => 12,
        ]);
    }

    public function quiz(): void
    {
        $this->render('quiz', [
            'pageTitle' => 'Ankieta i profil skóry | SkinHarmony',
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => '404 - Nie znaleziono strony | SkinHarmony',
        ]);
    }

    public function routine(): void
    {
        $this->render('routine', [
            'pageTitle' => 'Rutyna pielęgnacyjna | SkinHarmony',
        ]);
    }

    public function analyzer(): void
    {
        $this->render('analyzer', [
            'pageTitle' => 'Analiza składu INCI | SkinHarmony',
        ]);
    }
}