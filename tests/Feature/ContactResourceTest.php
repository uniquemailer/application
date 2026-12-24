<?php

use App\Filament\Resources\ContactResource;
use App\Filament\Resources\ContactResource\Pages\ManageContact;
use App\Models\Contact;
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
    $this->get(ContactResource::getUrl('index'))->assertSuccessful();
});

it('can create a contact', function () {
    $contactData = Contact::factory()->make();

    livewire(ManageContact::class)
        ->callAction(CreateAction::class, data: [
            'email' => $contactData->email,
            'first_name' => $contactData->first_name,
            'last_name' => $contactData->last_name,
            'contact_group_id' => $contactData->contact_group_id,
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas(Contact::class, [
        'email' => $contactData->email,
        'first_name' => $contactData->first_name,
        'last_name' => $contactData->last_name,
        'contact_group_id' => $contactData->contact_group_id,
    ]);
});

it('can edit a contact', function () {
    $contact = Contact::factory()->create();
    $fakeData = Contact::factory()->make();

    livewire(ManageContact::class)
        ->callTableAction(EditAction::class, $contact, data: [
            'email' => $fakeData->email,
            'first_name' => $fakeData->first_name,
            'last_name' => $fakeData->last_name,
            'contact_group_id' => $fakeData->contact_group_id,
        ])
        ->assertHasNoTableActionErrors();

    expect($contact->refresh())
        ->email->toBe($fakeData->email)
        ->first_name->toBe($fakeData->first_name)
        ->last_name->toBe($fakeData->last_name)
        ->contact_group_id->toBe($fakeData->contact_group_id);
});
