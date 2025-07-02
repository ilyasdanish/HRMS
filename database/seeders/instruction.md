<h1>How to create seeder</h1>
<p>php artisan make:seeder {SeederName}Seeder</p>
<p>Example (PermissionTableSeeder)</p>
<code>
php artisan make:seeder PermissionTableSeeder
</code>

In run function put

<pre>
$permissions = [
           'role-list',
           'role-create',
           'role-edit',
           'role-delete'
        ];

        foreach ($permissions as $permission) {
             Permission::create(['name' => $permission]);
        }
</pre>


Running Seeders

<pre>
php artisan db:seed
 
php artisan db:seed --class=PermissionTableSeeder
</pre>
