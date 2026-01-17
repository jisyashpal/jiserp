<?php
namespace App\Http\Controllers;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller {
    public function index() {
        $payrolls = Payroll::with('user')->latest()->paginate(15);
        return view('payroll.index', compact('payrolls'));
    }
}
