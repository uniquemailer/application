<?php

use App\Filament\Resources\ContactGroupResource;
use App\Filament\Resources\ContactGroupResource\Pages\ManageContactGroups;
use App\Models\ContactGroup;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'admin']);
    $user = User::factory()->create();
    $user->assignRole('admin');
    actingAs($user);
});

it('can render page', function () {
    $this->get(ContactGroupResource::getUrl('index'))->assertSuccessful();
});

it('can create a contact group', function () {
    $name = fake()->name();

    livewire(ManageContactGroups::class)
        ->callAction(CreateAction::class, data: [
            'name' => $name,
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas(ContactGroup::class, [
        'name' => $name,
    ]);
});

it('cannot create a contact group without a name', function () {
    livewire(ManageContactGroups::class)
        ->callAction(CreateAction::class, data: [
            'name' => '',
        ])
        ->assertHasActionErrors(['name' => 'required']);
});

it('can edit a contact group', function () {
    $contactGroup = ContactGroup::factory()->create();
    $newName = fake()->name();

    livewire(ManageContactGroups::class)
        ->callTableAction(EditAction::class, $contactGroup, data: [
            'name' => $newName,
        ])
        ->assertHasNoTableActionErrors();

    expect($contactGroup->refresh()->name)->toBe($newName);
});
