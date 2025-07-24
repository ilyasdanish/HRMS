<?php

namespace App\Http\Services;

use App\Models\EmployeeMeta;
use App\Models\Statuses;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Models\Notifications;
use App\Models\User;
use App\Notifications\CustomNotification;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PublicFunctions
{


    protected $baseUrl = "https://login.microsoftonline.com/";
    protected $graphUrl = "https://graph.microsoft.com/";

    protected $route2 = "/oauth2/v2.0/";
    protected $route = "/oauth2/";
    protected string $graphVersion = "v1.0";

    protected array $groupsIds = [];

    protected array $statuses = ['Pending', 'In-progress', 'Paused', 'Finished'];
    protected array $attendanceStatuses = [
        0   =>  'Absent',
        1   =>  'Present',
        2   =>  'On Leave',
        3   =>  'WFH',
        4   =>  'Public Holiday',
        5   =>  'Weekend',
        6   =>  'Not working day'
    ];

    protected array $attendanceStatusesClasses = [
        0   =>  'danger',
        1   =>  'success',
        2   =>  'light',
        3   =>  'info',
        4   =>  'warning',
        5   =>  'warning',
        6   =>  'warning'
    ];
    protected array $locations = ['AU' => "Australia", 'US' => 'United States', 'EU' => "Europe/UK", 'AE' => "United Arab Emirates", "CN" => "China/Hong Kong"];


    const INSUFFICIENT_PERMISSION = '<p>You don\'t have sufficient permission to view this page!</p>';

    protected array $religions = array(
                                "Christianity",
                                "Muslim",
                                "Hinduism",
                                "Buddhism",
                                "Sikhism",
                                "Judaism",
                                "Taoism",
                                "Confucianism",
                                "Shintoism",
                                "Zoroastrianism",
                                "Bahá'í Faith",
                                "Jainism",
                                "Shamanism",
                                "Paganism",
                                "Atheism",
                                "Agnosticism",
                                "Unitarian Universalism",
                                "Deism",
                                "Scientology",
                                "Other"
                                );

    protected array $currencies = [
        // Global Major Currencies
        'USD' => 'United States Dollar',
        'EUR' => 'Euro',
        'GBP' => 'British Pound Sterling',
        'JPY' => 'Japanese Yen',
        'AUD' => 'Australian Dollar',
        'CAD' => 'Canadian Dollar',
        'CHF' => 'Swiss Franc',
        'CNY' => 'Chinese Yuan',
        'HKD' => 'Hong Kong Dollar',
        'NZD' => 'New Zealand Dollar',
        'SEK' => 'Swedish Krona',
        'KRW' => 'South Korean Won',
        'SGD' => 'Singapore Dollar',
        'NOK' => 'Norwegian Krone',
        'MXN' => 'Mexican Peso',
        'INR' => 'Indian Rupee',
        'RUB' => 'Russian Ruble',
        'ZAR' => 'South African Rand',
        'BRL' => 'Brazilian Real',
        'TRY' => 'Turkish Lira',

        // Middle Eastern Currencies
        'AED' => 'UAE Dirham',
        'SAR' => 'Saudi Riyal',
        'QAR' => 'Qatari Riyal',
    ];




    protected array $dutyTypes = [
        'Select an option',
        'Full Time',
        'Part Time',
        'Contractual',
        'Other'
    ];

    protected array $fileTypes = [
        'pdf'   => ['icon' => 'fa-file-pdf', 'color' => 'alert-danger'],
        'doc'   => ['icon' => 'fa-file-word', 'color' => 'alert-primary'],
        'docx'  => ['icon' => 'fa-file-word', 'color' => 'alert-primary'],
        'xls'   => ['icon' => 'fa-file-excel', 'color' => 'alert-success'],
        'xlsx'  => ['icon' => 'fa-file-excel', 'color' => 'alert-success'],
        'ppt'   => ['icon' => 'fa-file-powerpoint', 'color' => 'alert-warning'],
        'pptx'  => ['icon' => 'fa-file-powerpoint', 'color' => 'alert-warning'],
        'txt'   => ['icon' => 'fa-file-alt', 'color' => 'alert-secondary'],
        'jpg'   => ['icon' => 'fa-file-image', 'color' => 'alert-info'],
        'jpeg'  => ['icon' => 'fa-file-image', 'color' => 'alert-info'],
        'png'   => ['icon' => 'fa-file-image', 'color' => 'alert-info'],
        'gif'   => ['icon' => 'fa-file-image', 'color' => 'alert-info'],
        'zip'   => ['icon' => 'fa-file-archive', 'color' => 'alert-dark'],
        'rar'   => ['icon' => 'fa-file-archive', 'color' => 'alert-dark'],
        'mp3'   => ['icon' => 'fa-file-audio', 'color' => 'alert-light'],
        'wav'   => ['icon' => 'fa-file-audio', 'color' => 'alert-light'],
        'mp4'   => ['icon' => 'fa-file-video', 'color' => 'alert-success'],
        'avi'   => ['icon' => 'fa-file-video', 'color' => 'alert-success'],
        'mov'   => ['icon' => 'fa-file-video', 'color' => 'alert-success'],
        'default' => ['icon' => 'fa-file', 'color' => 'alert-secondary'], // Default icon and color
    ];


    public function __construct()
    {
        $this->groupsIds[env('AUTH_VIEW_ONLY_GROUP')] = 'Only View';
        $this->groupsIds[env('AUTH_ADMIN_GROUP')] = 'Admin';
    }

    public function getMetaValue($key, $model){
        $rec = $model::select('meta_value')->where('meta_key', $key)->first();
        return $rec ? $rec->meta_value : '';
    }

    /**
     * @param $id // Employee UUId
     * @param $key // Meta Key
     * @return string
     */
    public function getEmployeeMetaValue($id, $key){
        $rec = EmployeeMeta::select('meta_value')->where('employee_id', $id)->where('meta_key', $key)->first();
        return $rec ? $rec->meta_value : '';
    }

    /**
     * Unique id/number
     * @return string
     */
    public function uniqueId(): string
    {
       $now = (string)microtime();
       $now = explode(' ', $now);
       $unique_id = $now[1].str_replace('.', '', $now[0]);
       unset($now);
       return $unique_id;
    }


    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isUserAuthentic(Request $request): bool
    {
        if($request->session()->get('_rootinc_azure_user_authentic'))
            return true;
        return false;
    }



    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isSuperAdminAuthentic(Request $request): bool
    {
        return auth()->user()->hasRole(['Super Admin', 'Super admin', 'Super user', 'Super User']) || auth()->user()->email == 'iyaqoob@enttec.com';
    }

    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isAdminAuthentic(Request $request): bool
    {
        if($request->session()->get('_admin_authentic') || $this->isSuperAdminAuthentic($request))
            return true;
        return false;
    }

    public function getUserName(Request $request){
        if($name = $request->session()->get('_rootinc_azure_profile_name'))
            return $name;
    }

    public function getUserEmail(Request $request){
        if($name = $request->session()->get('_rootinc_azure_profile_email'))
            return $name;
    }

    public function getUsers(Request $request, $type = 1){
        $users = [];
        foreach (User::all() as $user){
            if(in_array($type, json_decode($user->resources)))
                $users[$user->id] = $user->name;
        }

        return $users;
    }

    public function getUserByIds($ids){
        return User::whereIn('id', $ids)->get();
    }

    public function getUserById($id){
        return User::where('id', $id)->first();
    }

    public function getCurrentUser(Request $request){
        return User::where('email', $this->getUserEmail($request))->first();
    }

    public function getUserByEmail($email){
        return User::where('email', $email)->first();
    }

    public function getTagedUsers(Request $request, $textarea = 'comments'){
        $commentsArea = $request->input($textarea);
        // Extract tagged users' names from comments area
        preg_match_all('/@([a-zA-Z]+)/', $commentsArea, $matches);
        $taggedPeople = $matches[1]; // Array of tagged users from the textarea

        // Normalize tagged names by removing spaces
        $normalizedTaggedNames = array_map(function($name) {
            return str_replace(' ', '', $name);
        }, $taggedPeople);

        // Fetch users from the database and normalize their names
        $users = User::all()->mapWithKeys(function ($user) {
            return [str_replace(' ', '', $user->name) => $user->id];
        });

        // Find matching users
        $matchedUsers = $users->only($normalizedTaggedNames);

        // Get the IDs of matched users
        return $matchedUsers->values()->toArray();
    }

    public function getTagedLinks(Request $request, $textarea = 'comments', $type = 'feedback'){
        $commentsArea = $request->input($textarea);
        // Replace #id with <a href="route()">#id</a>
        return preg_replace_callback('/#(\d+)/', function ($matches) use ($type) {
            $id = $matches[1];
            $feedback = Feedback::find($id);
            $url = route("{$type}.view", $id); // Adjust route name as needed
            return '<a href="' . $url . '">#' . $feedback->name . '</a>';
        }, $commentsArea);
    }

    public function getCurrentUserResources(Request $request, $id){
        $user = $this->getCurrentUser($request);

        if($user && in_array($id, json_decode($user->resources)))
            return true;

        return false;
    }

    /**
     * @param Request $request
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function syncUsers(Request $request){
        $client = new Client();
        $token = $this->getToken($request);
        $users = [];
        if(!empty($token)) {
            foreach ($this->groupsIds as $key => $group) {
                $response = $client->get($this->graphUrl . $this->graphVersion . "/groups/{$key}/members", [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token
                    ],
                ]);

                $data = json_decode($response->getBody(), true);
                if(isset($data['value']) && !empty($data['value'])){
                    foreach ($data['value'] as $user){
                        $email = $user['userPrincipalName'];
                        $name = $user['displayName'];
                        $user = User::updateOrCreate(['email' => $email], [
                            'name' => $name,
                            'password' => Hash::make(rand(10000, 100000000))
                        ]);
                        if($user) {
                            $user->account_type = $group;
                            $user->update();
                        }
                    }

                }
            }
        }
    }

    public function getToken(Request $request)
    {
        $client = new Client();
        try {
            $response = $client->request('POST', $this->baseUrl . config('azure.tenant_id') . $this->route2 . "token", [
                'form_params' => [
                    'grant_type' => 'client_credentials',
                    'client_id' => config('azure.client.id'),
                    'client_secret' => config('azure.client.secret'),
                    'scope' => 'https://graph.microsoft.com/.default',
                ]
            ]);

            $contents = json_decode($response->getBody()->getContents());
            $request->session()->put('_enttec_azure_access_token', $contents->access_token);
            return $contents->access_token;
        } catch(RequestException $e) {
            Log::error($e->getMessage());
        }

        return '';

    }
    public function sendNotification($customEmail, $subject, $data)
    {
        try {
            $user = User::where('email', $customEmail)->first();
            if ($user) {
                //Log::info('Log before send notification');
                Notification::sendNow($user, new CustomNotification($customEmail, $subject, $data));
                //Log::info('Log after send notification');
            } else {
                Log::error("User not found for email: $customEmail");
            }
        } catch (\Exception $e) {
            Log::error("Error sending notification: " . $e->getMessage());
        }

    }

    public function createNotification($data)
    {
        try {
            $notification =  Notifications::create($data);

            foreach ($data['actions'] as $actionData) {
                $notification->actions()->create($actionData);
            }
        }catch (\Exception $e){
            Log::error($e->getMessage());
        }

    }

    public static function getTimeAgo($date)
    {
        $timestamp = strtotime($date);

        $strTime = array("second", "minute", "hour", "day", "month", "year");
        $length = array("60", "60", "24", "30", "12", "10");

        $currentTime = time();
        if ($currentTime >= $timestamp) {
            $diff = time() - $timestamp;
            for ($i = 0; $diff >= $length[$i] && $i < count($length) - 1; $i++) {
                $diff = $diff / $length[$i];
            }

            $diff = round($diff);
            $s = '';
            if ($diff > 1) {
                $s = 's';
            }
            return $diff . " " . $strTime[$i] . $s . " ago ";
        }
    }



    public function getLocations(){
        return $this->locations;
    }

    public function getReligions(){
        return $this->religions;
    }
    public function getDutyTypes(){
        return $this->dutyTypes;
    }
    public function getAttendanceStatuses(){
        return $this->attendanceStatuses;
    }
    public function getAttendanceStatusesClasses(){
        return $this->attendanceStatusesClasses;
    }

    public function getCurriences(){
        return $this->currencies;
    }

    public function getFileTypes(){
        return $this->fileTypes;
    }

    public function getTimeZones(){
        $timezones = [];
        foreach (timezone_identifiers_list() as $tz) {
            $offset = now()->setTimezone($tz)->format('P'); // UTC offset
            $timezones[$tz] = "$tz (UTC$offset)";
        }
        asort($timezones);

        return $timezones;
    }

    public function formatValuesForSelect($values, $parentId = null, $level = 0, $selected = null): array
    {
        $formatted = [];

        // Filter by parent_id
        $childValues = $values->where('parent_id', $parentId);

        foreach ($childValues as $child) {
            $formatted[] = [
                'id' => $child->id,
                'selected' => $selected == $child->id,
                'name' => str_repeat('-- ', $level) . $child->name, // Add indentation based on the level
                'children' => $this->formatValuesForSelect($values, $child->id, $level + 1, $selected)
            ];
        }

        return $formatted;
    }
}
