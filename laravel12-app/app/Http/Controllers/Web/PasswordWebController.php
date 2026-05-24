<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class PasswordWebController extends Controller
{
    public function forgot()               { return view('autenti.forgot-password'); }
    public function reset(Request $request){ return view('autenti.reset-password', ['token' => $request->token, 'email' => $request->email]); }
}
