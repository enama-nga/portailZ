<?php

namespace App\Http\Controllers;

use App\DataTables\RoleDataTable;

class RoleController extends Controller
{
    public function index(RoleDataTable $dataTable)
    {
        return $dataTable->render('roles.index');
    }
}
