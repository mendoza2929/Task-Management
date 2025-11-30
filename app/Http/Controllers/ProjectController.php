<?php
namespace App\Http\Controllers;
use App\Project;
use Illuminate\Http\Request;
class ProjectController extends Controller {
    public function index() {
        return response()->json(Project::all());
    }
    public function store(Request $request) {
        $this->validate($request, ['name' => 'required|string|max:255']);
        $project = Project::create(['name' => $request->name]);
        return response()->json($project, 201);
    }
}