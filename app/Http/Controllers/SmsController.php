<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class SmsController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'text' => 'required|string',
        ]);
        $response = Http::get('https://bhashsms.com/api/sendmsg.php', [
            'user'     => 'CYENOSURE_BW',
            'pass'     => '123456',
            'sender'   => 'BUZWAP',
            'phone'    => $validated['phone'],
            'text'     => $validated['text'],
            'priority' => 'wa',
            'stype'    => 'normal',
            'Params'   => '1,2,3',
        ]);
        return response()->json([
            'status' => $response->successful(),
            'body' => $response->body()
        ]);
    }
}