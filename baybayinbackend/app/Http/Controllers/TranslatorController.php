<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TranslatorController extends Controller
{
    // Translate text into Baybayin (mock example)
    public function translate(Request $request)
    {
        $text = $request->input('text', '');

        // Simple mock dictionary
        $map = [
            'a' => 'ᜀ',
            'e' => 'ᜁ',
            'i' => 'ᜁ',
            'o' => 'ᜂ',
            'u' => 'ᜂ',
            'ba' => 'ᜊ',
            'ka' => 'ᜃ',
        ];

        $translation = $text;
        foreach ($map as $latin => $baybayin) {
            $translation = str_replace($latin, $baybayin, $translation);
        }

        return response()->json(['input' => $text, 'translation' => $translation]);
    }
}
