<?php

namespace App\Http\Controllers;

use App\DataTables\EnvironmentDataTable;

class EnvironmentController extends Controller
{
    public function index(EnvironmentDataTable $dataTable)
    {
        return $dataTable->render('environments.index');
    }
}
