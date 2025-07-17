<?php

namespace App\Http\Controllers;

use App\Models\Checklists;
use App\Models\ChecklistSections;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $user = auth()->user();
        $checklist = Checklists::with(['sections','sections.todos'])->where('user_id', $user->id )->where('is_employee',  1)->first();

        if(empty($checklist)){
            $checklist = $this->createChecklist();
        }
        return view('dashboard',
            compact(
                'checklist'
            )
        );
    }

    private function createChecklist(){
        $user = auth()->user();
        $checklist = Checklists::create([
            'title' => $user->name . '--' . 'checklist',
            'user_id' => $user->id,
            'is_employee' => 1,
            'uuid' => Str::uuid(),
        ]);

        $section = $checklist->sections()
            ->where('user_id', $user->id)
            ->where('is_employee', 1)
            ->first();

        if (! $section) {
            $checklist->sections()->create([
                'name' => $user->name . '--' . 'section',
                'user_id' => $user->id,
                'is_employee' => 1,
                'uuid' => Str::uuid(),
            ]);
        }

        return $checklist;
    }
}
