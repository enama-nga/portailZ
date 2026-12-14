<?php

namespace App\Http\Controllers;

use App\DataTables\PartenaireDataTable;

class PartenaireController extends Controller
{
    public function index(PartenaireDataTable $dataTable)
    {
        return $dataTable->render('partenaires.index');
    }
}
