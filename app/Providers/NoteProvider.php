<?php

namespace App\Providers;

use App\Models\Note;
use App\Models\NoteEMR;

use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Note\Repositories\DbNoteRepository;

use App\ARP\Note\Repositories\NoteEMRRepository;
use App\ARP\Note\Repositories\DbNoteEMRRepository;

use Illuminate\Support\ServiceProvider;

class NoteProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(NoteRepository::class, function ($app) {
            return new DbNoteRepository(new Note());
        });

        $this->app->bind(NoteEMRRepository::class, function ($app) {
            return new DbNoteEMRRepository(new NoteEMR());
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
