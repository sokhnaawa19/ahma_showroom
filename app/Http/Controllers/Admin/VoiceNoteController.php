<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VoiceNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VoiceNoteController extends Controller
{
    public function index()
    {
        return view('admin.voice', [
            'placements' => config('ahma.voix'),
            'notes' => VoiceNote::all()->groupBy('placement'),
            'textes' => require database_path('data/voix.php'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'placement' => ['required', Rule::in(array_keys(config('ahma.voix')))],
            'lang' => ['required', Rule::in(array_keys(VoiceNote::LANGUES))],
            'audio' => ['required', 'file', 'mimetypes:audio/*,video/mp4,video/webm,application/ogg', 'max:4096'],
            'transcript' => ['nullable', 'string', 'max:3000'],
        ]);

        $existante = VoiceNote::where('placement', $data['placement'])->where('lang', $data['lang'])->first();
        if ($existante) {
            Storage::disk('uploads')->delete($existante->path);
        }

        VoiceNote::updateOrCreate(
            ['placement' => $data['placement'], 'lang' => $data['lang']],
            ['path' => $request->file('audio')->store('voix', 'uploads'), 'transcript' => $data['transcript'] ?? null],
        );

        return back()->with('succes', 'Note vocale enregistrée. Elle est en ligne.');
    }

    public function destroy(VoiceNote $voiceNote)
    {
        Storage::disk('uploads')->delete($voiceNote->path);
        $voiceNote->delete();

        return back()->with('succes', 'Note vocale supprimée.');
    }
}
