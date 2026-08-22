<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\CalculatorActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CalculatorController extends Controller
{
    public function index() { return view('calculator'); }
    public function dashboard() { return view('dashboard'); }

    public function saveActivity(Request $request)
    {
        try {
            CalculatorActivity::create([
                'session_id' => Session::getId(),
                'action_type' => $request->input('action_type', 'unknown'),
                'action_value' => (string) $request->input('action_value', '-'),
                'expression' => (string) $request->input('expression', '-'),
                'result' => '-', 
            ]);

            return response()->json(['status' => 'success']);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function calculate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'expression' => ['required', 'string', 'regex:/^(\-?[0-9]+(?:\.[0-9]+)?)\s*([\+\-\*\/])\s*(\-?[0-9]+(?:\.[0-9]+)?)$/'],
            'operator' => 'required|in:+,-,*,/'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        $expression = $request->input('expression');
        preg_match('/^(\-?[0-9]+(?:\.[0-9]+)?)\s*([\+\-\*\/])\s*(\-?[0-9]+(?:\.[0-9]+)?)$/', $expression, $matches);
        
        $num1 = floatval($matches[1]);
        $op = $matches[2];
        $num2 = floatval($matches[3]);
        $result = 0;

        if ($op === '/' && $num2 == 0) {
            CalculatorActivity::create([
                'session_id' => Session::getId(),
                'action_type' => 'error',
                'action_value' => 'error',
                'expression' => $expression,
                'result' => 'Error',
            ]);
            return response()->json([
                'expression' => $expression,
                'result' => 'Cannot divide by zero'
            ]);
        }

        switch ($op) {
            case '+': $result = $num1 + $num2; break;
            case '-': $result = $num1 - $num2; break;
            case '*': $result = $num1 * $num2; break;
            case '/': $result = $num1 / $num2; break;
        }

        CalculatorActivity::create([
            'session_id' => Session::getId(),
            'action_type' => 'calculation',
            'action_value' => $op,
            'expression' => $expression,
            'result' => (string) $result,
        ]);

        return response()->json([
            'expression' => $expression,
            'result' => $result
        ]);
    }

    public function dashboardData(Request $request)
    {
        $query = CalculatorActivity::query();

        $filter = $request->input('filter', 'all');

        if ($filter == 'today') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($filter == 'yesterday') {
            $query->whereDate('created_at', \Carbon\Carbon::yesterday());
        } elseif ($filter == 'last_7_days') {
            $query->where('created_at', '>=', \Carbon\Carbon::today()->subDays(6));
        } elseif ($filter == 'last_30_days') {
            $query->where('created_at', '>=', \Carbon\Carbon::today()->subDays(29));
        } elseif ($filter == 'custom') {
            $start = $request->input('start_date');
            $end = $request->input('end_date');
            if ($start && $end) {
                $query->whereBetween('created_at', [$start, \Carbon\Carbon::parse($end)->endOfDay()]);
            }
        }

        $totalActions = (clone $query)->count();
        $totalCalculations = (clone $query)->where('action_type', 'calculation')->count();
        $totalSessions = (clone $query)->distinct('session_id')->count('session_id');

        $operatorStats = (clone $query)->select('action_value as operator', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total_usage'))
                                       ->whereNotNull('action_value')
                                       ->groupBy('action_value')
                                       ->orderBy('total_usage', 'DESC')
                                       ->get();

        $firstStat = $operatorStats->first();
        $mostUsedOperator = $firstStat->operator ?? '-';
        $mostUsedCount = $firstStat->total_usage ?? 0;

        $trendStats = (clone $query)->select(\Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'), \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
                                     ->groupBy('date')
                                     ->orderBy('date', 'ASC')
                                     ->get();

        // Data History
        if ($request->has('search') && $request->search != '') {
            $search = str_replace(' ', '', $request->search);
            $query->where(function($q) use ($search) {
                $q->whereRaw("REPLACE(expression, ' ', '') LIKE ?", ['%' . $search . '%'])
                  ->orWhere('result', 'LIKE', '%' . $search . '%');
            });
        }
        $history = (clone $query)->orderBy('created_at', 'DESC')->limit(100)->get();

        return response()->json([
            'summary' => [
                'total_actions' => $totalActions,
                'total_calculations' => $totalCalculations,
                'most_used_operator' => $mostUsedOperator,
                'most_used_count' => $mostUsedCount,
                'total_sessions' => $totalSessions
            ],
            'chart' => $operatorStats,
            'chart_trend' => $trendStats,
            'history' => $history
        ]);
    }

    public function historyData(Request $request)
    {
        $query = CalculatorActivity::query();

        $filter = $request->input('filter', 'all');

        if ($filter == 'today') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($filter == 'yesterday') {
            $query->whereDate('created_at', \Carbon\Carbon::yesterday());
        } elseif ($filter == 'last_7_days') {
            $query->where('created_at', '>=', \Carbon\Carbon::today()->subDays(6));
        } elseif ($filter == 'last_30_days') {
            $query->where('created_at', '>=', \Carbon\Carbon::today()->subDays(29));
        } elseif ($filter == 'custom') {
            $start = $request->input('start_date');
            $end = $request->input('end_date');
            if ($start && $end) {
                $query->whereBetween('created_at', [$start, \Carbon\Carbon::parse($end)->endOfDay()]);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $search = str_replace(' ', '', $request->search);
            
            $query->where(function($q) use ($search) {
                $q->whereRaw("REPLACE(expression, ' ', '') LIKE ?", ['%' . $search . '%'])
                  ->orWhere('result', 'LIKE', '%' . $search . '%');
            });
        }

        // pagenation
        $history = $query->orderBy('created_at', 'DESC')->paginate(20);

        return response()->json($history);
    }
}
