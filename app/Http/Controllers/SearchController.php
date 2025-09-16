<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all'); // all, projects, tasks
        $status = $request->get('status');
        $sortBy = $request->get('sort', 'relevance'); // relevance, date, name
        
        if (empty($query)) {
            return view('search.index', [
                'query' => '',
                'results' => collect(),
                'stats' => ['projects' => 0, 'tasks' => 0, 'total' => 0],
                'type' => $type,
                'status' => $status,
                'sortBy' => $sortBy
            ]);
        }
        
        $results = $this->performSearch($query, $type, $status, $sortBy);
        $stats = $this->getSearchStats($query);
        
        return view('search.index', compact('query', 'results', 'stats', 'type', 'status', 'sortBy'));
    }
    
    private function performSearch($query, $type, $status, $sortBy)
    {
        $results = collect();
        
        if ($type === 'all' || $type === 'projects') {
            $projects = $this->searchProjects($query, $status, $sortBy);
            $results = $results->merge($projects->map(function($project) use ($query) {
                return [
                    'type' => 'project',
                    'item' => $project,
                    'relevance_score' => $this->calculateRelevance($query, $project->name . ' ' . $project->description)
                ];
            }));
        }
        
        if ($type === 'all' || $type === 'tasks') {
            $tasks = $this->searchTasks($query, $status, $sortBy);
            $results = $results->merge($tasks->map(function($task) use ($query) {
                return [
                    'type' => 'task',
                    'item' => $task,
                    'relevance_score' => $this->calculateRelevance($query, $task->title . ' ' . $task->body)
                ];
            }));
        }
        
        return $this->sortResults($results, $sortBy);
    }
    
    private function searchProjects($query, $status, $sortBy)
    {
        $userId = auth()->id();
        return Project::where(function(Builder $q) use ($userId){
                $q->where('user_id', $userId)
                  ->orWhereHas('collaborators', function(Builder $cq) use ($userId){
                      $cq->where('users.id', $userId);
                  });
            })
            ->where(function (Builder $builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->orWhereHas('tasks', function (Builder $taskQuery) use ($query) {
                            $taskQuery->where('title', 'LIKE', "%{$query}%")
                                     ->orWhere('body', 'LIKE', "%{$query}%");
                        });
            })
            ->with(['tasks' => function($query) {
                $query->select('id', 'project_id', 'title', 'status');
            }])
            ->get();
    }
    
    private function searchTasks($query, $status, $sortBy)
    {
        $userId = auth()->id();
        return Task::whereHas('project', function (Builder $projectQuery) use ($userId) {
                $projectQuery->where(function(Builder $q) use ($userId){
                    $q->where('user_id', $userId)
                      ->orWhereHas('collaborators', function(Builder $cq) use ($userId){
                          $cq->where('users.id', $userId);
                      });
                });
            })
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('body', 'LIKE', "%{$query}%");
            })
            ->when($status, function (Builder $builder) use ($status) {
                $builder->where('status', $status);
            })
            ->with(['project' => function($query) {
                $query->select('id', 'name');
            }])
            ->get();
    }
    
    private function calculateRelevance($query, $text)
    {
        $query = strtolower($query);
        $text = strtolower($text);
        $words = explode(' ', $query);
        $score = 0;
        
        foreach ($words as $word) {
            if (empty(trim($word))) continue;
            
            // Tam kelime eşleşmesi (yüksek puan)
            if (strpos($text, $word) !== false) {
                $score += 10;
            }
            
            // Başlangıçta eşleşme (orta puan)
            if (strpos($text, $word) === 0) {
                $score += 5;
            }
            
            // Benzer kelimeler için basit kontrol
            $wordLength = strlen($word);
            if ($wordLength > 3 && strpos($text, substr($word, 0, 3)) !== false) {
                $score += 2;
            }
        }
        
        return $score;
    }
    
    private function sortResults($results, $sortBy)
    {
        switch ($sortBy) {
            case 'relevance':
                return $results->sortByDesc('relevance_score');
            case 'date':
                return $results->sortByDesc(function($item) {
                    return $item['item']->updated_at;
                });
            case 'name':
                return $results->sortBy(function($item) {
                    return $item['type'] === 'project' ? $item['item']->name : $item['item']->title;
                });
            default:
                return $results->sortByDesc('relevance_score');
        }
    }
    
    private function getSearchStats($query)
    {
        $projectCount = Project::where('user_id', auth()->id())
            ->where(function (Builder $builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
            })->count();
            
        $taskCount = Task::whereHas('project', function (Builder $projectQuery) {
                $projectQuery->where('user_id', auth()->id());
            })
            ->where(function (Builder $builder) use ($query) {
                $builder->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('body', 'LIKE', "%{$query}%");
            })->count();
            
        return [
            'projects' => $projectCount,
            'tasks' => $taskCount,
            'total' => $projectCount + $taskCount
        ];
    }
    
    public function suggestions(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 1) {
            return response()->json([]);
        }
        
        $projectSuggestions = Project::where('user_id', auth()->id())
            ->where('name', 'LIKE', "%{$query}%")
            ->limit(5)
            ->pluck('name')
            ->map(function($name) {
                return ['text' => $name, 'type' => 'project'];
            });
            
        $taskSuggestions = Task::whereHas('project', function (Builder $projectQuery) {
                $projectQuery->where('user_id', auth()->id());
            })
            ->where('title', 'LIKE', "%{$query}%")
            ->limit(5)
            ->pluck('title')
            ->map(function($title) {
                return ['text' => $title, 'type' => 'task'];
            });
            
        $suggestions = $projectSuggestions->merge($taskSuggestions)->take(8);
        
        return response()->json($suggestions);
    }
}