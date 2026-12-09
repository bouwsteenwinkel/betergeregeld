<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Middleware\PortalAuth;
use App\Models\Portal\PortalContact;
use App\Models\Portal\PortalLoginCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * Inloggen op het klantportaal met een code van 6 cijfers per e-mail. Geen wachtwoorden.
 *
 * - We zeggen nooit of een e-mailadres bekend is (anders is het portaal een adressenlijst-checker).
 * - Code is gehasht opgeslagen, 15 minuten geldig, maximaal 5 pogingen, en eenmalig.
 * - Snelheidslimieten per IP en per e-mailadres op zowel aanvragen als invoeren.
 */
class PortalLoginController extends Controller
{
	private const GELDIG_MINUTEN = 15;
	private const MAX_POGINGEN = 5;

	public function show(Request $request): View|RedirectResponse
	{
		if ($request->session()->get(PortalAuth::SESSION_KEY)) {
			return redirect('/nl/portaal/tickets');
		}
		return view('portal.login', ['stap' => 'mail']);
	}

	public function sendCode(Request $request): RedirectResponse
	{
		$data = $request->validate(['email' => ['required', 'email', 'max:190']]);
		$email = mb_strtolower(trim($data['email']));

		$ipKey = 'portal-code-ip:' . $request->ip();
		$mailKey = 'portal-code-mail:' . sha1($email);
		if (RateLimiter::tooManyAttempts($ipKey, 10) || RateLimiter::tooManyAttempts($mailKey, 3)) {
			return back()->withErrors(['email' => 'Te veel aanvragen. Probeer het over een paar minuten opnieuw.'])->withInput();
		}
		RateLimiter::hit($ipKey, 15 * 60);
		RateLimiter::hit($mailKey, 15 * 60);

		$contact = PortalContact::with('client')->where('email', $email)->where('active', true)->first();
		if ($contact && $contact->client?->active) {
			$code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
			PortalLoginCode::where('portal_contact_id', $contact->id)->whereNull('used_at')->update(['used_at' => now()]);
			PortalLoginCode::create([
				'portal_contact_id' => $contact->id,
				'code_hash' => Hash::make($code),
				'expires_at' => now()->addMinutes(self::GELDIG_MINUTEN),
				'ip' => $request->ip(),
			]);
			try {
				Mail::raw(implode("\n", [
					"Beste {$contact->name},",
					'',
					"Uw inlogcode voor het klantportaal van Beter Geregeld ICT is: {$code}",
					'',
					'De code is ' . self::GELDIG_MINUTEN . ' minuten geldig en werkt één keer.',
					'Heeft u deze code niet aangevraagd? Dan kunt u deze mail negeren.',
					'',
					'Beter Geregeld ICT',
					'088 254 5101',
				]), fn ($m) => $m->to($contact->email, $contact->name)->subject("Uw inlogcode: {$code}"));
			} catch (\Throwable $e) {
				Log::error('portal_code_mail: ' . $e->getMessage());
				report($e);
			}
		} else {
			Log::info('portal_code_onbekend: ' . $request->ip());
		}

		$request->session()->put('portal_login_email', $email);

		return redirect('/nl/portaal/code');
	}

	public function showCode(Request $request): View|RedirectResponse
	{
		if (! $request->session()->get('portal_login_email')) {
			return redirect('/nl/portaal');
		}
		return view('portal.login', ['stap' => 'code', 'email' => $request->session()->get('portal_login_email')]);
	}

	public function verify(Request $request): RedirectResponse
	{
		$data = $request->validate(['code' => ['required', 'string', 'max:12']]);
		$email = (string) $request->session()->get('portal_login_email');
		$code = preg_replace('/\D/', '', $data['code']);
		$fout = back()->withErrors(['code' => 'Deze code klopt niet of is verlopen. Vraag zo nodig een nieuwe code aan.']);

		$ipKey = 'portal-verify-ip:' . $request->ip();
		if ($email === '' || RateLimiter::tooManyAttempts($ipKey, 20)) {
			return $fout;
		}
		RateLimiter::hit($ipKey, 15 * 60);

		$contact = PortalContact::with('client')->where('email', $email)->where('active', true)->first();
		$login = $contact ? PortalLoginCode::where('portal_contact_id', $contact->id)
			->whereNull('used_at')->where('expires_at', '>', now())->latest('id')->first() : null;

		if (! $login || ! $contact->client?->active) {
			return $fout;
		}
		if ($login->attempts >= self::MAX_POGINGEN) {
			$login->update(['used_at' => now()]);
			return $fout;
		}
		if (! Hash::check($code, $login->code_hash)) {
			$login->increment('attempts');
			return $fout;
		}

		$login->update(['used_at' => now()]);
		$contact->update(['last_login_at' => now()]);
		$request->session()->regenerate();
		$request->session()->forget('portal_login_email');
		$request->session()->put(PortalAuth::SESSION_KEY, $contact->id);

		return redirect('/nl/portaal/tickets');
	}

	public function logout(Request $request): RedirectResponse
	{
		$request->session()->forget(PortalAuth::SESSION_KEY);
		$request->session()->regenerateToken();
		return redirect('/nl/portaal')->with('status', 'U bent uitgelogd.');
	}
}
