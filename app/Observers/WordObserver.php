<?php

namespace App\Observers;

use App\Models\Word;
use Illuminate\Support\Facades\Storage;

class WordObserver
{
    /**
     * Handle the Word "created" event.
     */
    public function created(Word $word): void
    {
        //
    }

    /**
     * Handle the Word "updated" event.
     */
    public function updated(Word $word): void
    {
        //
    }

    /**
     * Handle the Word "deleted" event.
     */
    public function deleted(Word $word): void
    {
         if ($word->image_path) {
            Storage::disk('download')->delete($word->image_path);
        }

        if ($word->voice_path) {
            Storage::disk('download')->delete($word->voice_path);
        }
    }

    /**
     * Handle the Word "restored" event.
     */
    public function restored(Word $word): void
    {
        //
    }

    /**
     * Handle the Word "force deleted" event.
     */
    public function forceDeleted(Word $word): void
    {
        //
    }
}
