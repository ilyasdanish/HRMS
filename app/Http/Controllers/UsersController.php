<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
class UsersController extends Controller
{
    const PERMISSION_NAME = 'user';
    const ROUTE_NAME = 'users';
    const VIEW_NAME = 'users';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var User
     */
    protected User $_dbModel;

    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected EmployeeServices $employeeServices;

    protected PublicFunctions $publicFunctions;
    function __construct(User $user, PublicFunctions $publicFunctions, EmployeeServices $employeeServices)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $user;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
    }
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeChangeStatus = route("{$this->routeName}.change.status");
        $routeName = $this->routeName;
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $canEdit = auth()->user()->can($permissionEdit);
        $rows = User::all();
        $pageTitle = "User Management";
        return view("{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'pageTitle',
                'routeChangeStatus',
                'rows',
                'canEdit',
                'routeName',
                'isAdmin'
            )
        );
    }

    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getAjaxData(Request $request)
    {
        if ($request->ajax()) {
            $rows = $this->_dbModel::orderBy('name')->get();

            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('role', function ($user) {
                    return $user->roles->pluck('name')->map(function ($role) {
                        return "<span class='badge bg-success rounded-pill me-1'>$role</span>";
                    })->join(' ');
                })
                ->addColumn('region', function ($user) use ($request) {
                    $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
                    $region = '';
                    if($isAdmin)
                        $region = $user->employee?->region?->name;
                    return $region;
                })
                ->addColumn('status', function ($user) {
                    $isChecked = $user->status == 1 ? 'checked="checked"' : '';
                    if (auth()->user()->can('user-edit')) {
                        return '<div class="toggle-box">
                            <input type="checkbox"
                                   name="status"
                                   data-size="small"
                                   data-toggle="toggle"
                                   data-onvalue="1"
                                   data-offvalue="0"
                                   data-user-id="' . $user->uuid . '"
                                   data-onlabel="Enable"
                                   data-offlabel="Disable"
                                   data-onstyle="success"
                                   data-offstyle="danger"
                                   ' . $isChecked . '>
                        </div>';
                    }else{
                        $class = $user->status == 1 ? 'success' : 'danger';
                        $status = $user->status == 1 ? 'Enable' : 'Disable';
                        return "<span class='btn btn-sm text-white rounded-0 bg-".$class." me-1 px-3'>$status</span>";
                    }
                    //return $user->status == 1 ? "<span class='badge bg-success p-2'>Active</span>" : "<span class='badge bg-danger p-2'>In-Active</span>";
                })
                ->addColumn('action', function ($user) {
                    $actions = '';

                    // Check for permissions and build action buttons
                    if (auth()->user()->can('user-edit')) {
                        $actions .= '<a href="' . route('users.edit', $user->uuid) . '" class="btn btn-primary-soft btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit User">
                            <i class="fa fa-edit"></i>
                        </a>';
                    }
                    if (auth()->user()->can('user-delete') && $user->id !== auth()->user()->id) {
                        $actions .= '<button data-route="' . route('users.destroy', $user->uuid) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Delete User">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['role', 'action', 'status'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): View
    {
        $roles = Role::pluck('name','name')->all();

        return view('users.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles'));

        return redirect()->route('settings.users.roles')
            ->with('success','User created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $uuid
     * @return Response
     */
    public function show($uuid): View
    {
        $user = User::where('uuid', $uuid)->firstOrFail();

        return view('users.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  string  $id
     * @return Response
     */
    public function edit($uuid): View
    {
        $user = User::where('uuid', $uuid)->firstOrFail();
        $roles = Role::pluck('name','name')->all();
        $userRole = $user->roles->pluck('name','name')->all();

        return view('users.create',compact('user','roles','userRole'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $uuid
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $uuid): RedirectResponse
    {
        // Validate the input
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $uuid . ',uuid', // Use UUID in unique rule
            'password' => 'nullable|same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();

        // Hash the password if provided
        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, ['password']); // Exclude password if not set
        }

        // Find the user by UUID
        $user = User::where('uuid', $uuid)->firstOrFail();

        // Check if 'Super Admin' role is being removed and prevent it if it's the last one
        if (!in_array('Super Admin', $request->input('roles'))) {
            $superAdminCount = User::role('Super Admin')->count();
            if ($superAdminCount <= 1) {
                return redirect()->route('users.index')
                    ->with('error', 'At least one Super Admin must exist.');
            }
        }


        // Update the user
        $user->update($input);

        $user->syncRoles($request->input('roles'));

        // Redirect with success message
        return redirect()->route('settings.users.roles')
            ->with('success', 'User updated successfully');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function changeStatus(Request $request): JsonResponse
    {
        $id = $request->input('user_id');
        $status = $request->input('status');

        $user = User::where('uuid', $id)->first();

        if($user) {
            $user->update(['status' => $status]);

            $employee = Employee::where('id', $user->employee_id)->first();
            if ($employee) {
                $employee->update(['status' => $status]);
            }
            $receivers[] = $user;

            // Send Notification
            /**
             * send notification to Hr and Managers
             */

            if (!empty($receivers)) {

                foreach ($receivers as $receiver) {

                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                    $loggedInUser = auth()->user()->name;
                    if($status) {
                        $statusText = 'granted';
                        $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Your access has been granted.</h4>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Granted by:</strong>{$loggedInUser}</p>";
                    }else{
                        $statusText = 'removed';
                        $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Your access has been removed.</h4>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Revoke by:</strong>{$loggedInUser}</p>";
                    }
                    $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";

//                    $this->publicFunctions->createNotification([
//                        'title' => "A new {$leaveType->name} request has been included within your system.",
//                        'type' => 'alert',
//                        'content' => implode('', $notificationData),
//                        'timestamp' => now(),
//                        'user' => $receiver->name,
//                        'user_email' => $receiver->email,
//                        'actions' => []
//                    ]);

                    $notificationData = ['content' => implode('', $notificationData)];

                    $this->publicFunctions->sendNotification($receiver->email, "Login access has been {$statusText}", $notificationData);
                }
            }

            // Return a success response with a custom message
            return response()->json([
                'success' => true,
                'message' => 'Status change successfully',
            ]);
        }

        // Return a success response with a custom message
        return response()->json([
            'success' => false,
            'message' => 'Failed to update status.',
        ]);


    }


    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|RedirectResponse
     */
    public function destroy($uuid, Request $request)
    {
        $user = User::where('uuid', $uuid)->first();

        if ($user && $request->ajax()) {
            $user->delete();
            return response()->json(['success' => 'User deleted successfully']);
        }


        if($user) $user->delete();
        return redirect()->route('settings.users.roles')
            ->with('success','User deleted successfully');
    }



}
