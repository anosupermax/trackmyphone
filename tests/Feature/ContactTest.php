<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_contact_page_renders_the_contact_form(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Send us a message')
            ->assertSee(route('contact.store'));
    }

    public function test_contact_form_sends_the_message_to_support_email(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => '  Ada   Obi ',
            'email' => 'Ada@Example.com',
            'subject' => "  Question   about my payment\nplease ",
            'message' => 'I paid for a tracking session but it has not started.',
        ])
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('status');

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail) {
            return $mail->hasTo(config('tracking.support_email'))
                && $mail->hasReplyTo('ada@example.com', 'Ada Obi')
                && $mail->hasSubject('Contact form: Question about my payment please')
                && $mail->senderName === 'Ada Obi'
                && $mail->senderEmail === 'ada@example.com'
                && $mail->messageBody === 'I paid for a tracking session but it has not started.'
                && str_contains($mail->render(), 'I paid for a tracking session but it has not started.');
        });
    }

    public function test_contact_form_rejects_invalid_input(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'A',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_form_ignores_honeypot_submissions(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'subject' => 'Buy cheap phones',
            'message' => 'This spam message should never reach the support inbox.',
            'website' => 'https://spam.example.com',
        ])
            ->assertRedirect(route('contact').'#contact-form')
            ->assertSessionHas('status');

        Mail::assertNothingSent();
    }
}
