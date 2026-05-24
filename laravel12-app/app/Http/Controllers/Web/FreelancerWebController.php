<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
class FreelancerWebController extends Controller
{
    public function index()   { return view('freelancers.index'); }
    public function show($id) { return view('freelancers.show', ['freelancerId' => $id]); }
}
