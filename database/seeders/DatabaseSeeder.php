<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\Service;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->truncateTables([
            'roles',
            'templates',
            'services',
            'contact_groups',
            'contact_group_service',
            'contacts',
            'email_audits',
            'api_audits',
            'users',
        ]);

        Role::create(['name' => 'user']);
        Role::create(['name' => 'admin']);

        Template::factory(5)->create();
        $groups = ContactGroup::factory(5)->create();
        Contact::factory(100)->recycle($groups)->create();

        User::factory(3)->user()->create();
        User::factory()->admin()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);


        Service::factory(3)
            ->hasAttached($groups)
            ->create();
    }

    private function truncateTables(array $tables): void
    {
        Schema::disableForeignKeyConstraints();
        Model::unguard();

        try {
            foreach ($tables as $table) {
                DB::table($table)->truncate();
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
