<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        //return "Aqui se veran todos los Posts: ";
        return view('posts.index');
    }

    public function create(){
        //return "Aqui se mostraran un formulario para crear: ";
        return view('posts.create');
    }
    public function show($post){
        //return "Aqui se mostraran el postss {$post}";

        // return view('posts.show', [
        //     'post' => $post
        // ]);

        return view('posts.show', compact('post'));
    }
}
