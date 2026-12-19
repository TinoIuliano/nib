<?php

use App\Http\Controllers\AdminDocumentPrintController;
use App\Http\Controllers\SeoController;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Account\Profile;
use App\Livewire\Rides\CreateRide;
use App\Livewire\Rides\RideDetail;
use App\Models\Page;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

// Calendari pubblici, visibili anche senza login
Route::view('/eventi', 'calendar.events')->name('events.index');
Route::view('/gare', 'calendar.races')->name('races.index');
Route::view('/sponsor', 'sponsors.index')->name('sponsors.index');
Route::get('/contattaci', \App\Livewire\ContactForm::class)->name('contact.show');

// Grandi Giri: elenco, edizioni per anno e dettaglio con le tappe
Route::get('/grandi-giri', [\App\Http\Controllers\GrandiGiriController::class, 'index'])->name('grandi-giri.index');
Route::get('/grandi-giri/{giro}', [\App\Http\Controllers\GrandiGiriController::class, 'giro'])->where('giro', '[a-z-]+')->name('grandi-giri.giro');
Route::get('/grandi-giri/{giro}/{anno}', [\App\Http\Controllers\GrandiGiriController::class, 'edizione'])->where(['giro' => '[a-z-]+', 'anno' => '[0-9]{4}'])->name('grandi-giri.edizione');

Route::get('/admin/documenti/{slug}/stampa', AdminDocumentPrintController::class)
    ->middleware(['auth', 'role:admin'])
    ->where('slug', '[a-z0-9-]+')
    ->name('admin.documenti.stampa');

Route::get('/pagine/{slug}', function (string $slug) {
    $page = Page::where('is_visible', true)->where('slug', $slug)->firstOrFail();

    if ($page->login_required && ! Auth::check()) {
        return redirect()->route('login');
    }

    if ($page->route_name) {
        return redirect()->route($page->route_name);
    }

    if ($page->slug === 'squadra') {
        $members = User::active()->with('roles')->get();

        return view('pages.team', ['page' => $page, 'members' => $members]);
    }

    if ($page->slug === 'societa') {
        return view('pages.society', [
            'page' => $page,
            'president' => User::active()->role('presidente')->first(),
            'councillors' => User::active()->role('consigliere')->get(),
        ]);
    }

    return view('pages.show', ['page' => $page]);
})->name('pages.show');

Route::middleware('guest')->group(function () {
    Route::get('/registrati', Register::class)->name('register');
    Route::get('/accedi', Login::class)->name('login');
    Route::get('/password-dimenticata', ForgotPassword::class)->name('password.request');
});

// Il link della mail si apre spesso in un browser senza sessione (app mail del telefono): la verifica non richiede il login,
// basta il link firmato con l'hash dell'email.
Route::get('/verifica-email/{id}/{hash}', function (Request $request, int $id, string $hash) {
    $user = User::find($id);

    abort_unless($user && hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

    if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
        event(new Verified($user));
    }

    if (Auth::check()) {
        return redirect()->route('account.home');
    }

    return redirect()->route('login')->with('status', __('Email verificata. Accedi per continuare.'));
})->middleware(['signed', 'throttle:10,1'])->name('verification.verify');

// Accessibile anche da loggati: il componente chiede conferma prima di uscire
Route::get('/reimposta-password/{token}', ResetPassword::class)->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::view('/verifica-email', 'auth.verify-email')->name('verification.notice');

    Route::post('/verifica-email/invia', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:3,1')->name('verification.send');

    Route::post('/esci', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});

// Disiscrizione dalle comunicazioni promozionali: link firmato presente in ogni mail
Route::get('/comunicazioni/disiscrizione/{user}', function (int $user) {
    $member = User::find($user);

    if ($member?->marketing_consent_at !== null) {
        $member->forceFill(['marketing_consent_at' => null])->save();
        \App\Support\ConsentLogger::record('marketing', false, $member, 'link di disiscrizione');
    }

    return redirect('/')->with('status', __('Hai annullato l\'iscrizione alle comunicazioni promozionali.'));
})->middleware(['signed', 'throttle:10,1'])->name('marketing.unsubscribe');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/area-personale', 'account.home')->name('account.home');
    Route::get('/area-personale/profilo', Profile::class)->name('profile.edit');
    Route::view('/area-personale/tessera-socio', 'account.membership-card')->name('account.membership-card');
    Route::get('/area-personale/tessera-socio/immagine/{card}', \App\Http\Controllers\CsiCardImageController::class)
        ->whereNumber('card')->name('account.csi-card.image');
    Route::get('/area-personale/tessere-csi', \App\Livewire\Account\CsiCards::class)->name('account.csi-cards');
    Route::get('/area-personale/tracce-gpx', \App\Livewire\Account\GpxTracks::class)->name('account.gpx-tracks');
    Route::get('/area-personale/tracce-gpx/{track}/scarica', [\App\Http\Controllers\GpxTrackDownloadController::class, 'track'])
        ->middleware('throttle:30,1')->whereNumber('track')->name('gpx-tracks.download');
    Route::get('/area-personale/scarica-dati', \App\Http\Controllers\MemberDataExportController::class)
        ->middleware('throttle:3,10')->name('account.data-export');
    Route::view('/storico-giri', 'rides.history')->name('rides.history');
    Route::get('/area-personale/nuovo-giro', CreateRide::class)->name('rides.create');
    Route::get('/giri/{ride}/modifica', CreateRide::class)->name('rides.edit');
});

// Pagina del giro: gli ospiti vedono solo l'anteprima di condivisione (non indicizzabile), poi il login
Route::get('/giri/{ride}', RideDetail::class)
    ->middleware([\App\Http\Middleware\RideSharePreview::class, 'auth', 'verified'])
    ->whereNumber('ride')
    ->name('rides.show');
Route::get('/giri/{ride}/traccia.gpx', [\App\Http\Controllers\GpxTrackDownloadController::class, 'ride'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->whereNumber('ride')
    ->name('rides.gpx');
Route::get('/giri/{ride}/anteprima.jpg', \App\Http\Controllers\RidePreviewController::class)
    ->middleware('throttle:60,1')
    ->whereNumber('ride')
    ->name('rides.preview');
