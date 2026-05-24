<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
class ChatWebController extends Controller
{
    public function index()   { return view('chat.index'); }
    public function show($id) { return view('chat.index', ['activeChatId' => $id]); }
}
