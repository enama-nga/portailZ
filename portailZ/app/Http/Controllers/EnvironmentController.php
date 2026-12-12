<?php

namespace App\Http\Controllers;

use App\DataTables\EnvironmentDataTable;
use App\Models\Environment;
use Illuminate\View\View;

class EnvironmentController extends Controller
{
    public function index(EnvironmentDataTable $dataTable)
    {
        $environments = Environment::all();
        return $dataTable->render('environments.index', compact('environments'));
    }
}
