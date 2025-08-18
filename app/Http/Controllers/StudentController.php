<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class StudentController extends Controller
{
 public function abc() {
   $name='riaz';
   $a=40;
   $b=30;
   // $college="it house";
   return view('first', compact('name','a','b'));

 }
 
}
