<?php

namespace App\Http\Services;

use App\Models\Checklists;
use App\Models\ChecklistSections;
use App\Models\ChecklistTodos;

class ChecklistServices
{
    protected EmployeeServices $employeeServices;
    protected Checklists $checklist;
    protected ChecklistSections $checklistSections;
    protected ChecklistTodos $checklistTodos;


    public function __construct(
        EmployeeServices $employeeServices,
        ChecklistSections $checklistSections,
        ChecklistTodos $checklistTodos
    ) {
        $this->employeeServices = $employeeServices;
        $this->checklistSections = $checklistSections;
        $this->checklistTodos = $checklistTodos;
    }

    public function saveTodos(Checklists $checklist): void
    {
        $this->checklist = $checklist;



    }
}
