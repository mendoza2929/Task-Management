<?php
namespace App\Http\Controllers;
use App\Task;
use App\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class TaskController extends Controller {
   public function index(Request $request) {
		if ($request->is('api/*')) {
			$projectId = $request->query('project_id');
			$tasks = $projectId
				? Task::where('project_id', $projectId)->get()
				: Task::all();
			return response()->json($tasks);
		}
		$projects = Project::all();
		return view('tasks.index', compact('projects'));
	}
  public function store(Request $request)
	{
		
		$validator = Validator::make($request->all(), [
			'name'       => 'required|string|max:255',
			'project_id' => 'sometimes|integer|exists:projects,id',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		$projectId = $request->has('project_id') && $request->project_id !== '' 
					? $request->project_id 
					: null;

		$priority = Task::where('project_id', $projectId)->max('priority');
		$priority = $priority ? $priority + 1 : 1;

		$task = Task::create([
			'name'       => $request->name,
			'priority'   => $priority,
			'project_id' => $projectId,
		]);

		return response()->json($task, 201);
	}

	public function update(Request $request, $id)
	{
		$task = Task::findOrFail($id);

		$validator = Validator::make($request->all(), [
			'name'       => 'required|string|max:255',
			'project_id' => 'sometimes|integer|exists:projects,id',
		]);

		if ($validator->fails()) {
			return response()->json(['errors' => $validator->errors()], 422);
		}

		$projectId = $request->has('project_id') && $request->project_id !== '' 
					? $request->project_id 
					: null;

		$task->update([
			'name'       => $request->name,
			'project_id' => $projectId,
		]);

		return response()->json($task);
	}
    public function destroy($id) {
        $task = Task::findOrFail($id);
        $task->delete();
        $this->reorderPriorities($task->project_id);
        return response()->json(null, 204);
    }
    public function reorder(Request $request) {
        $taskIds = $request->input('order', []);
        foreach ($taskIds as $index => $taskId) {
            Task::where('id', $taskId)->update(['priority' => $index + 1]);
        }
        return response()->json(['message' => 'Tasks reordered']);
    }
    private function reorderPriorities($projectId) {
        $tasks = Task::where('project_id', $projectId)->orderBy('priority')->get();
        foreach ($tasks as $index => $task) {
            $task->priority = $index + 1;
            $task->save();
        }
    }
}