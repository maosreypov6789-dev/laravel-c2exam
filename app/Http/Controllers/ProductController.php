<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function index()
    {
        return view('products.index');
    }

    public function create()
    {
        return view('products.create');
    }

    public function show($id)
{
    return view('products.show', compact('id'));
}
}