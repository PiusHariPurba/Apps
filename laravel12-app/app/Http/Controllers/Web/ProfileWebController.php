<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
class ProfileWebController extends Controller
{
    public function index() { return view('profile.index'); }
}
