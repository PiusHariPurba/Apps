<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
class TaskWebController extends Controller
{
    public function index()  { return view('tasks.index'); }
    public function create() { return view('tasks.create'); }
    public function show($id){ return view('tasks.show', ['taskId' => $id]); }
}
