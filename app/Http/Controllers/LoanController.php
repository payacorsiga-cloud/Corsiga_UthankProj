<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $loans = Loan::query()
            ->with('debtor')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $types = Loan::query()
            ->whereNotNull('type')
            ->distinct()
            ->pluck('type');

        return view('loans.index', [
            'loans' => $loans,
            'types' => $types,
        ]);
    }
}
