<?php

use App\Livewire\FolderBrowser;
use App\Livewire\Organogram;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');
    
    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect('/documents');
    }
    
    return back()->withErrors(['email' => 'Invalid credentials']);
})->name('login.post');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/documents', FolderBrowser::class)->name('documents');
    Route::get('/organogram', Organogram::class)->name('organogram');
    Route::get('/organogram-view', function () {
        $departments = \App\Models\Department::active()
            ->root()
            ->with('childrenRecursive.departmentType')
            ->get();
        return view('livewire.organogram-graph', ['departments' => $departments]);
    })->name('organogram.view');
});

Route::get('/org-chart/{slug?}', [App\Http\Controllers\OrgChartController::class, 'index']);
