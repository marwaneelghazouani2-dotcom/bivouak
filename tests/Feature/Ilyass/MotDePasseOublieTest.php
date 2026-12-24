<?php

namespace Tests\Feature\Ilyass;

use App\Mail\CodeReinitialisationMotDePasseMail;
use App\Models\Client;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MotDePasseOublieTest extends TestCase
{
    use DatabaseTransactions;

    public function test_un_client_peut_reinitialiser_son_mot_de_passe_avec_le_code_recu(): void
    {
        Mail::fake();
        $code = null;

        $this->get(route('connexion'))
            ->assertOk()
            ->assertSee(route('mot-de-passe-oublie'), false);

        $this->post(route('mot-de-passe-oublie.envoyer'), [
            'email' => 'mehdi@bivouak.test',
        ])->assertRedirect(route('mot-de-passe-oublie.code'));

        Mail::assertSent(CodeReinitialisationMotDePasseMail::class, function (CodeReinitialisationMotDePasseMail $mail) use (&$code) {
            $code = $mail->donnees['code'];

            return $mail->hasTo('mehdi@bivouak.test') && strlen($code) === 6;
        });

        $this->get(route('mot-de-passe-oublie.code'))
            ->assertOk()
            ->assertSee('code a été envoyé');

        $this->post(route('mot-de-passe-oublie.code.verifier'), ['code' => $code])
            ->assertRedirect(route('mot-de-passe-oublie.nouveau'));

        $this->get(route('mot-de-passe-oublie.nouveau'))
            ->assertOk()
            ->assertSee('Nouveau mot de passe');

        $this->post(route('mot-de-passe-oublie.changer'), [
            'mot_de_passe' => 'nouveau-secret-2026',
            'mot_de_passe_confirmation' => 'nouveau-secret-2026',
        ])->assertRedirect(route('connexion'))
            ->assertSessionHas('succes', 'Votre mot de passe a été modifié. Vous pouvez maintenant vous connecter.');

        $this->assertTrue(Hash::check('nouveau-secret-2026', Client::where('email', 'mehdi@bivouak.test')->value('mot_de_passe_hash')));
        $this->get(route('mot-de-passe-oublie.nouveau'))
            ->assertRedirect(route('mot-de-passe-oublie'));
    }

    public function test_un_code_incorrect_ne_permet_pas_de_changer_le_mot_de_passe(): void
    {
        Mail::fake();
        $codeValide = null;

        $this->post(route('mot-de-passe-oublie.envoyer'), [
            'email' => 'mehdi@bivouak.test',
        ])->assertRedirect(route('mot-de-passe-oublie.code'));

        Mail::assertSent(CodeReinitialisationMotDePasseMail::class, function (CodeReinitialisationMotDePasseMail $mail) use (&$codeValide) {
            $codeValide = $mail->donnees['code'];

            return true;
        });

        $this->from(route('mot-de-passe-oublie.code'))
            ->post(route('mot-de-passe-oublie.code.verifier'), ['code' => $codeValide === '999999' ? '000000' : '999999'])
            ->assertSessionHasErrors('code');

        $this->get(route('mot-de-passe-oublie.nouveau'))
            ->assertRedirect(route('mot-de-passe-oublie'));
    }

    public function test_cinq_codes_incorrects_bloquent_la_reinitialisation(): void
    {
        Mail::fake();
        $codeValide = null;

        $this->post(route('mot-de-passe-oublie.envoyer'), [
            'email' => 'mehdi@bivouak.test',
        ])->assertRedirect(route('mot-de-passe-oublie.code'));

        Mail::assertSent(CodeReinitialisationMotDePasseMail::class, function (CodeReinitialisationMotDePasseMail $mail) use (&$codeValide) {
            $codeValide = $mail->donnees['code'];

            return true;
        });

        $codeIncorrect = $codeValide === '999999' ? '000000' : '999999';

        for ($essai = 1; $essai < 5; $essai++) {
            $this->from(route('mot-de-passe-oublie.code'))
                ->post(route('mot-de-passe-oublie.code.verifier'), ['code' => $codeIncorrect])
                ->assertSessionHasErrors('code');
        }

        $this->post(route('mot-de-passe-oublie.code.verifier'), ['code' => $codeIncorrect])
            ->assertRedirect(route('mot-de-passe-oublie'));

        $this->get(route('mot-de-passe-oublie.nouveau'))
            ->assertRedirect(route('mot-de-passe-oublie'));
    }

    public function test_un_email_inconnu_affiche_la_meme_etape_sans_envoyer_de_mail(): void
    {
        Mail::fake();

        $this->post(route('mot-de-passe-oublie.envoyer'), [
            'email' => 'inconnu@bivouak.test',
        ])->assertRedirect(route('mot-de-passe-oublie.code'));

        $this->get(route('mot-de-passe-oublie.code'))
            ->assertOk()
            ->assertSee('Si cette adresse correspond à un compte')
            ->assertDontSee('class="alerte alerte-succes"', false);

        Mail::assertNothingSent();
    }
}
