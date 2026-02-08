<?php

namespace App\Controllers;

use App\Helpers\PatternHelper;

class IndexController extends BaseController
{
    public function index(): void
    {
        $patterns = PatternHelper::getAllPatterns();

        $this->render('index', compact('patterns'));
    }
}