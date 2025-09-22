<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    /**
     * Display the documentation index page
     */
    public function index()
    {
        return view('docs.index');
    }

    /**
     * Display a specific documentation section
     */
    public function show($section)
    {
        $validSections = [
            'getting-started',
            'dashboard',
            'clients',
            'products',
            'orders',
            'suppliers',
            'invoices',
            'cash-flow',
            'accounts-receivable',
            'accounts-payable',
            'expenses',
            'calculations',
            'reports',
            'troubleshooting'
        ];

        if (!in_array($section, $validSections)) {
            abort(404);
        }

        return view("docs.{$section}");
    }
}
