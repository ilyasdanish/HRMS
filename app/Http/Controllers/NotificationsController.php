<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Notifications;
use App\Models\NotificationActions;
use App\Notifications\CustomNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notifiable;
use Yajra\DataTables\Facades\DataTables;

class NotificationsController extends Controller
{

    const PERMISSION_NAME = 'notifications';
    const ROUTE_NAME = 'notifications';
    const VIEW_NAME = 'notifications';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Notifications
     */
    protected Notifications $_dbModel;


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

    protected $isAuth = false;



    public function __construct(Notifications $notifications, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $notifications;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
    }
    //
    public function index(Request $request)
    {

        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
//        $routeGetData = route("{$this->routeName}.data");
//        $routeSave = route("{$this->routeName}.save.data");
        $notifications = $this->_dbModel::where('user_email', auth()->user()->email)->orderBy('id', 'desc')->get();
        $pageTitle = "Notifications";
        $routeName = $this->routeName;
        return view("{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
//                'routeCreate',
//                'routeSave',
//                'routeGetData',
                'pageTitle',
                'notifications',
                'routeName'
            )
        );
    }
    public function show($id, Notifications $notification)
    {
        $notification = $this->_dbModel::find($id);
        $notification->load('actions');
        $notification->read = 1;
        $notification->update();
        return view('notifications.show', compact('notification'));
    }

    public function getUnreadNotificationsWithCount(Request $request)
    {
        $unreadNotifications = $this->_dbModel::where('read', false)
            ->where('user_email', auth()->user()->email)
            ->orderByDesc('timestamp')
            ->take(3)
            ->get();

        $unreadCount = $this->_dbModel::where('read', false)
            ->where('user_email', auth()->user()->email)
            ->count();

        return [
            'notifications' => $unreadNotifications,
            'unreadCount' => $unreadCount,
        ];
    }

    public function sendNotification($customEmail, $data)
    {
        try {
            // Notify the custom email address via email
            $user = User::where('email', $customEmail);
            //$notification = new Notification();
            $user->notify(new CustomNotification($customEmail, $data));
        }catch (\Exception $e){
            Log::error($e->getMessage());
        }

    }
}
