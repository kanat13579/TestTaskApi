<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Получение списка задач с фильтром и сортировкой.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:todo,in_progress,done',
            'sort' => 'sometimes|in:asc,desc',
        ]);

        $query = Task::query();

        // Фильтрация по статусу
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Сортировка по due_date asc или desc
        if (!empty($validated['sort'])) {
            $query->orderBy('due_date', $validated['sort']);
        }

        $tasks = $query->get();

        return response()->json([
            'data' => $tasks
        ]);
    }

    /**
     * Создание новой задачи.
     *
     * @param StoreTaskRequest $request
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create($request->validated());

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    /**
     * Обновление существующей задачи.
     *
     * @param UpdateTaskRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => "Task with id {$id} not found"], 404);
        }

        $task->update($request->validated());

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $task
        ]);

    }

    /**
     * Удаление задачи.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => "Task with id {$id} not found"], 404);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
}
