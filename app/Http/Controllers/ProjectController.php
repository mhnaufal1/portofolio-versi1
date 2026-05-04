<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller {
    public function index() {
        $projects = DB::table('projects')->get();
        return view('pages.project', compact('projects'));
    }
}