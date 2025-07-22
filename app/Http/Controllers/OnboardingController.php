<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Models\Attachments;
use App\Models\Bank;
use App\Models\Checklists;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Region;
use App\Models\SignedDocuments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    protected EmployeeServices $employeeServices;
    protected DocumentServices $documentServices;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(EmployeeServices $employeeServices, DocumentServices $documentServices)
    {
        $this->middleware('auth');
        $this->employeeServices = $employeeServices;
        $this->documentServices = $documentServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $user = auth()->user();
        $employeeId = $user->employee_id ?? null;
        $checklist = Checklists::with(['sections','sections.todos'])->where('user_id', $user->id )->where('title', $user->name . '--' . 'onboarding--checklist')->where('is_employee',  1)->first();

        if(empty($checklist)){
            $checklist = $this->createChecklist();
        }

//        $regions = Region::all();
//        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        $employee = Employee::findOrFail(trim($employeeId));

        $metaFields = EmployeeMeta::where('employee_id', $employee->id)->pluck('meta_value', 'meta_key')->toArray();

        // Extract critical meta fields or set default values
        $positionId = $metaFields['position_id'] ?? null;
        $bankId = $metaFields['bank_id'] ?? null;
        $departmentId = $metaFields['department_id'] ?? null;
        $regionId = $metaFields['region_id'] ?? null;

        // Merge meta fields into the row
        $employee = array_merge($employee->toArray(), $metaFields);

        if (!empty($employee['profile_image'])) {
            //$employee['profile_image'] = Storage::url($employee['profile_image']); // Generates the public URL
            // Use $fileUrl in your view or response
        }

        // Convert back to an object (stdClass or Eloquent model)
        $rowModel = Employee::findOrFail(trim($employeeId));
        $rowModel->setRawAttributes($employee);
        $currentEmployee = $rowModel;

        $banks = Bank::whereHas('regions', function ($query) use ($regionId) {
            $query->where('regions.id', $regionId);
        })
            ->with('regions')
            ->where('status', 1)
            ->orderBy('name')
            ->get();





        $pageTitle = 'Onboarding';
        $pageDescription = 'We’re thrilled to have you on board! Please take some time to review everything here so you’re up to speed with all the important company information and processes.';
        return view('pages.employees.onboarding',
            compact(
                'pageTitle',
                'pageDescription',
                'currentEmployee',
                'checklist',
                'banks'
            )
        );
    }

    private function createChecklist(){
        $user = auth()->user();
        $checklist = Checklists::create([
            'title' => $user->name . '--' . 'onboarding--checklist',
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
                'name' => 'To-do list',
                'user_id' => $user->id,
                'is_employee' => 1,
                'uuid' => Str::uuid(),
            ]);
        }

        return $checklist;
    }

    public function getSignedDocuments($type, Request $request){
        return $this->documentServices->getEmployeeDocumentsData($type, $request);
    }

    public function uploadSignedDocuments($id, Request $request){
        $request->validate([
            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120', // Each file must be a valid type and max 2MB
        ]);

        $document = Documents::where('uuid', $id)->first();

        $row = SignedDocuments::updateOrCreate([
            'document_id' => $document->id,
            'user_id' => auth()->user()->id,
            'status' => 1,
            'signed_date' => now()
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
            $path = $file->storeAs('uploads/documents/attachments', $filename);

            $files= [
                'record_id' => $row->id,
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'type' => 'signed_documents',
                'filetype' => $file->getClientMimeType(),
            ];
            Attachments::create($files);
        }

        if ($row && $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Uploaded successfully']);
        }
        return redirect()->back()
            ->with('success','Uploaded successfully');
    }

}
