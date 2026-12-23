<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '912345678',
        ], $overrides);
    }

    public function test_name_with_five_characters_fails(): void
    {
        $response = $this->post(route('contacts.store'), $this->validData(['name' => 'Maria']));

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_phone_with_eight_digits_fails(): void
    {
        $response = $this->post(route('contacts.store'), $this->validData(['phone' => '91234567']));

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_invalid_email_fails(): void
    {
        $response = $this->post(route('contacts.store'), $this->validData(['email' => 'not-an-email']));

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_duplicate_email_fails(): void
    {
        Contact::create($this->validData());

        $response = $this->post(route('contacts.store'), $this->validData([
            'name' => 'Jane Smith',
            'phone' => '923456789',
        ]));

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('contacts', 1);
    }

    public function test_duplicate_phone_fails(): void
    {
        Contact::create($this->validData());

        $response = $this->post(route('contacts.store'), $this->validData([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]));

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('contacts', 1);
    }

    public function test_update_name_with_five_characters_fails(): void
    {
        $contact = Contact::create($this->validData());

        $response = $this->put(route('contacts.update', $contact), $this->validData(['name' => 'Maria']));

        $response->assertSessionHasErrors('name');
        $this->assertSame('John Smith', $contact->fresh()->name);
    }

    public function test_update_phone_with_eight_digits_fails(): void
    {
        $contact = Contact::create($this->validData());

        $response = $this->put(route('contacts.update', $contact), $this->validData(['phone' => '91234567']));

        $response->assertSessionHasErrors('phone');
        $this->assertSame('912345678', $contact->fresh()->phone);
    }

    public function test_update_invalid_email_fails(): void
    {
        $contact = Contact::create($this->validData());

        $response = $this->put(route('contacts.update', $contact), $this->validData(['email' => 'not-an-email']));

        $response->assertSessionHasErrors('email');
        $this->assertSame('john@example.com', $contact->fresh()->email);
    }

    public function test_update_duplicate_email_fails(): void
    {
        Contact::create($this->validData());
        $contact = Contact::create($this->otherData());

        $response = $this->put(route('contacts.update', $contact), $this->otherData(['email' => 'john@example.com']));

        $response->assertSessionHasErrors('email');
        $this->assertSame('jane@example.com', $contact->fresh()->email);
    }

    public function test_update_duplicate_phone_fails(): void
    {
        Contact::create($this->validData());
        $contact = Contact::create($this->otherData());

        $response = $this->put(route('contacts.update', $contact), $this->otherData(['phone' => '912345678']));

        $response->assertSessionHasErrors('phone');
        $this->assertSame('923456789', $contact->fresh()->phone);
    }

    public function test_update_keeping_own_email_and_phone_passes(): void
    {
        $contact = Contact::create($this->validData());

        $response = $this->put(route('contacts.update', $contact), $this->validData(['name' => 'John Smith Jr']));

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('contacts.show', $contact));
        $this->assertSame('John Smith Jr', $contact->fresh()->name);
    }

    private function otherData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '923456789',
        ], $overrides);
    }
}
