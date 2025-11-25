<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class AdminController extends Controller
{

    // Dashboard View Function
    public function index()
    {
        return view('dashboard');
    }

    // view Category Function
    public function view_category()
    {
        return view('view_category');
    }

    // view Gallery Function
    public function view_gallery()
    {
        return view('view_gallery');
    }

    // View Service Function
    public function view_service()
    {
        return view('view_service');
    }

    // View Blog Function
    public function view_blog()
    {
        return view('view_blog');
    }

    // View Event Function
    public function view_event()
    {
        return view('view_event');
    }

    // View Company Function
    public function view_company()
    {
        return view('view_company');
    }

    // View Contact Function
    public function view_contact()
    {
        return view('view_contact');
    }

    // Add Category View Function
    public function add_category()
    {
        return view('add_category');
    }

    // Edit Category View Function
    public function edit_category()
    {
        return view('edit_category');
    }

    // Delete Category View Function
    public function delete_category()
    {
        // return view('edit_category');
    }

    // Add gallery view Function
    public function add_gallery()
    {
        return view('add_gallery');
    }

    // Edit Gallery View Function
    public function edit_gallery()
    {
        return view('edit_gallery');
    }

    // Delete Gallery View Function
    public function delete_gallery() {}

    // Add Service View Function
    public function  add_service()
    {
        return view('add_service');
    }

    // Edit Service ViewFunction
    public function edit_service()
    {
        return view('edit_service');
    }
    // Delete service Function
    public function delete_service() {}

    // Add Blog View Function
    public function add_blog()
    {
        return view('add_blog');
    }

    // Edit Blog View Function
    public function edit_blog()
    {
        return view('edit_blog');
    }

    // delete Blog Function
    public function delete_blog() {}

    // Add Event View Function
    public function add_event()
    {
        return view('add_event');
    }

    // Edit Event View Function
    public function edit_event()
    {
        return view('edit_event');
    }

    // Delete Event Function
    public function delete_event() {}

    // Add Company  View Function
    public function add_company()
    {
        return view('add_company');
    }

    // Edit Company View function
    public function edit_company()
    {
        return view('edit_company');
    }

    // Detailed View Company Function
    public function detailed_view_company()
    {
        return view('detailed_view_company');
    }

    // Delete Company Function
    public function delete_company() {}

    // Edit Company Logo View function
    public function edit_logo()
    {
        return view('edit_logo');
    }
}
