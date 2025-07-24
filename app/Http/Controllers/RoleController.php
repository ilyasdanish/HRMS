<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{

    const PERMISSION_NAME = 'role';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {



        return view('roles.index');

    }

    public function getAjaxData(Request $request)
    {
        if ($request->ajax()) {
            $roles = Role::orderBy('id','DESC');

            return DataTables::of($roles)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('color', function ($role){
                    foreach(['default' => 'Default (Logo Blue)', 'admin' => 'Indigo (Purple)'] as $key => $color):
                        if($role->color == $key )
                           return $color;
                    endforeach;

                    return 'Default (Logo Blue)';
                })
                ->addColumn('action', function ($role) {
                    $actions = '';

                    // Check permissions before rendering buttons

                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route('roles.edit',$role->id) . '" class="btn btn-primary-soft btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Role"><i class="fa fa-edit"></i></a> ';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION) && $role->name != 'Super Admin') {
                        $actions .= '<button data-route="' . route('roles.destroy',$role->id) . '"
                                             data-csrf="'.csrf_token().'"
                                             class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="top"
                                             title="Delete Role"><i class="fa fa-trash"></i></button> ';
                    }

                    return $actions;
                })
                ->rawColumns(['action']) // Allow HTML rendering in the action column
                ->make(true);
        }

        return view('roles.index'); // View for DataTable UI
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): View
    {
        $permission = Permission::get();
        return view('roles.create',compact('permission'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'color' => 'nullable|string',
            'permission' => 'required|array',
        ]);

        // Create a new role
        $role = Role::create([
            'name' => $request->input('name'),
            'color' => $request->input('color')
        ]);

        // Assign permissions
        $permissionsID = array_map(
            function ($value) {
                return (int) $value;
            },
            $request->input('permission')
        );

        $role->syncPermissions($permissionsID);

        return redirect()->route('settings.users.roles')
            ->with('success', 'Role created successfully');
    }




    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id): View
    {
        $role = Role::find($id);
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();

        return view('roles.create',compact('role','permission','rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $this->validate($request, [
            'name' => 'required',
            'color' => 'nullable|string',
            'permission' => 'required',
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->color = $request->input('color');
        $role->save();

        $permissionsID = array_map(
            function($value) { return (int)$value; },
            $request->input('permission')
        );

        $role->syncPermissions($permissionsID);

        return redirect()->back()
            ->with('success','Role updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse|RedirectResponse
     */
    public function destroy($id, Request $request)
    {
        $role = Role::find($id);

        if ($request->ajax()) {
            if ($role->name == 'Super Admin') {
                return response()->json(['error' => 'Role can not be deleted']);
            }
            $role->delete();
            return response()->json(['success' => 'Role deleted successfully']);
        }

        // Without ajax call

        if ($role->name == 'Super Admin') {
            return redirect()->route('roles.index')
                ->with('error', 'Role can not be deleted');
        }

        $role->delete();

        return redirect()->route('settings.users.roles')
            ->with('success', 'Role deleted successfully');
    }
}
