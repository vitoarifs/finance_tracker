<?php

use Livewire\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public string $period = 'month';

    public function setPeriod(string $p): void
    {
        $this->period = $p;
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        Transaction::where('id', $id)->where('user_id', auth()->id())->firstOrFail()->delete();
        session()->flash('message', 'Transaksi berhasil dihapus.');
    }

    private function range(): array
    {
        return match ($this->period) {
            'day'   => [Carbon::today(), Carbon::tomorrow()],
            'week'  => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'month' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'year'  => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
        };
    }

    private function prevRange(): array
    {
        return match ($this->period) {
            'day'   => [Carbon::yesterday(), Carbon::today()],
            'week'  => [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()],
            'month' => [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()],
            'year'  => [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()],
        };
    }

    public function render(): mixed
    {
        [$from, $to]   = $this->range();
        [$pFrom, $pTo] = $this->prevRange();

        $base = fn($r) => Transaction::where('transactions.user_id', auth()->id())
                            ->whereBetween('transactions.created_at', $r);

        $income  = $base([$from, $to])->where('transactions.type', 'income')->sum('transactions.amount');
        $expense = $base([$from, $to])->where('transactions.type', 'expense')->sum('transactions.amount');
        $balance = $income - $expense;

        $pIncome  = $base([$pFrom, $pTo])->where('transactions.type', 'income')->sum('transactions.amount');
        $pExpense = $base([$pFrom, $pTo])->where('transactions.type', 'expense')->sum('transactions.amount');

        $incomeDiff  = $pIncome  > 0 ? round((($income  - $pIncome)  / $pIncome)  * 100, 1) : 0;
        $expenseDiff = $pExpense > 0 ? round((($expense - $pExpense) / $pExpense) * 100, 1) : 0;

        // Cashflow per bulan (untuk chart tahunan)
        $results = Transaction::where('transactions.user_id', auth()->id())
            ->whereYear('transactions.created_at', now()->year)
            ->select(
                DB::raw('MONTH(transactions.created_at) as month'),
                DB::raw('SUM(CASE WHEN transactions.type="income" THEN transactions.amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN transactions.type="expense" THEN transactions.amount ELSE 0 END) as expense'),
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $chartMap = [];
        for ($m = 1; $m <= 12; $m++) {
            $name = Carbon::create(null, $m)->translatedFormat('M');
            $chartMap[$name] = ['income' => 0, 'expense' => 0];
        }
        foreach ($results as $row) {
            $name = Carbon::create(null, $row->month)->translatedFormat('M');
            $chartMap[$name] = ['income' => (float)$row->income, 'expense' => (float)$row->expense];
        }

        // Kategori pengeluaran
        $categories = Transaction::where('transactions.user_id', auth()->id())
            ->where('transactions.type', 'expense')
            ->whereBetween('transactions.created_at', [$from, $to])
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $transactions = Transaction::with('category')
            ->where('transactions.user_id', auth()->id())
            ->whereBetween('transactions.created_at', [$from, $to])
            ->latest('transactions.created_at')
            ->paginate(5);

        return $this->view(compact(
            'income', 'expense', 'balance',
            'incomeDiff', 'expenseDiff',
            'chartMap', 'categories', 'transactions',
        ))->layout('layouts.app')->title('Dashboard');
    }
}; ?>

<div class="min-h-screen bg-slate-50 text-slate-900 p-3 md:p-8 space-y-6">

    {{-- Flash Message --}}
    @if(session('message'))
        <div class="max-w-7xl mx-auto bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-r-lg shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="text-sm font-medium">{{ session('message') }}</span>
        </div>
    @endif

    {{-- Header --}}
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Dashboard Keuangan</h1>
            <p class="text-slate-500 mt-1 flex items-center gap-2">
                <span class="font-semibold text-indigo-600">{{ auth()->user()->name }}</span> 
                <span class="text-slate-300">|</span> 
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
        
        {{-- Filter Period - Scrollable on Mobile --}}
        <div class="overflow-x-auto pb-2 lg:pb-0">
            <div class="flex p-1 bg-white border border-slate-200 rounded-xl shadow-sm w-max">
                @foreach(['day' => 'Hari', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun'] as $k => $v)
                    <button wire:click="setPeriod('{{ $k }}')"
                        class="px-5 py-2 text-sm font-bold rounded-lg transition-all
                            {{ $period === $k ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                        {{ $v }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">
        
        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            {{-- Main Balance --}}
            <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-xl shadow-indigo-100 flex flex-col justify-between overflow-hidden relative group">
                <div class="relative z-10">
                    <p class="text-indigo-100 text-xs font-bold uppercase tracking-widest mb-1">Saldo Bersih</p>
                    <p class="text-3xl font-black truncate">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                </div>
                <div class="mt-4 inline-flex items-center gap-1 text-xs font-bold px-2 py-1 bg-white/20 rounded-lg w-fit">
                    {{ $balance >= 0 ? '↑ SURPLUS' : '↓ DEFISIT' }}
                </div>
                {{-- Decorative Circle --}}
                <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform"></div>
            </div>

            {{-- Income Card --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Pemasukan</p>
                <p class="text-2xl font-bold text-emerald-600 truncate">Rp {{ number_format($income, 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center gap-1.5 {{ $incomeDiff >= 0 ? 'text-emerald-600' : 'text-rose-600' }} font-bold text-xs">
                    <span class="flex items-center justify-center w-5 h-5 rounded-full {{ $incomeDiff >= 0 ? 'bg-emerald-50' : 'bg-rose-50' }}">
                        {{ $incomeDiff >= 0 ? '↑' : '↓' }}
                    </span>
                    {{ abs($incomeDiff) }}% <span class="text-slate-400 font-normal">vs sebelumnya</span>
                </div>
            </div>

            {{-- Expense Card --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Pengeluaran</p>
                <p class="text-2xl font-bold text-rose-600 truncate">Rp {{ number_format($expense, 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center gap-1.5 {{ $expenseDiff <= 0 ? 'text-emerald-600' : 'text-rose-600' }} font-bold text-xs">
                    <span class="flex items-center justify-center w-5 h-5 rounded-full {{ $expenseDiff <= 0 ? 'bg-emerald-50' : 'bg-rose-50' }}">
                        {{ $expenseDiff >= 0 ? '↑' : '↓' }}
                    </span>
                    {{ abs($expenseDiff) }}% <span class="text-slate-400 font-normal">vs sebelumnya</span>
                </div>
            </div>

            {{-- Savings Rate --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                @php $rate = $income > 0 ? max(0, round(($balance / $income) * 100, 1)) : 0; @endphp
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Savings Rate</p>
                <p class="text-2xl font-bold text-sky-600">{{ $rate }}%</p>
                <div class="mt-2 flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-sky-500" style="width: {{ min($rate, 100) }}%"></div>
                    </div>
                    <span class="text-[10px] font-bold {{ $rate >= 20 ? 'text-emerald-600' : 'text-amber-500' }}">
                        {{ $rate >= 20 ? 'TARGET ✓' : 'TARGET 20%' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Main Analytics --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Chart --}}
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 md:p-7 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                    <h3 class="text-lg font-bold text-slate-800">Arus Kas Bulanan {{ now()->year }}</h3>
                    <div class="flex items-center gap-4 bg-slate-50 px-4 py-2 rounded-xl">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-600">
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Masuk
                        </div>
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-600">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span> Keluar
                        </div>
                    </div>
                </div>
                <div class="relative h-64 md:h-72">
                    <canvas id="cashflowChart"></canvas>
                </div>
            </div>

            {{-- Category Breakdown --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Top Pengeluaran</h3>
                <div class="space-y-6">
                    @php $totalCat = $categories->sum('total'); @endphp
                    @forelse($categories as $i => $cat)
                        @php
                            $pct = $totalCat > 0 ? round(($cat->total / $totalCat) * 100) : 0;
                            $bars = ['bg-indigo-500','bg-emerald-500','bg-rose-500','bg-amber-500','bg-sky-500'];
                            $bar  = $bars[$i % count($bars)];
                        @endphp
                        <div>
                            <div class="flex justify-between items-end mb-2">
                                <span class="text-sm font-bold text-slate-700">{{ $cat->name }}</span>
                                <span class="text-sm font-bold text-slate-900">Rp {{ number_format($cat->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden flex">
                                <div class="h-full {{ $bar }} rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1 font-bold uppercase tracking-wider">{{ $pct }}% dari total pengeluaran</p>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <div class="bg-slate-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <p class="text-sm text-slate-400">Data tidak tersedia</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Transactions Section --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <h3 class="text-lg font-bold text-slate-800">Transaksi Terakhir</h3>
                <div class="flex w-full md:w-auto gap-2">
                    <a href="{{ route('income.create') }}" class="flex-1 md:flex-none text-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                        + Masuk
                    </a>
                    <a href="{{ route('expense.create') }}" class="flex-1 md:flex-none text-center px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                        - Keluar
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50 text-[10px] uppercase tracking-widest text-slate-400 font-bold">
                        <tr>
                            <th class="px-6 py-4">Informasi Transaksi</th>
                            <th class="px-6 py-4 hidden sm:table-cell">Tipe</th>
                            <th class="px-6 py-4 text-right">Nominal</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-700">{{ $trx->category->name ?? 'Tanpa Kategori' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-6 py-4 hidden sm:table-cell">
                                <span class="px-3 py-1 text-[10px] font-black uppercase rounded-lg {{ $trx->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $trx->type === 'income' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <p class="text-sm font-black {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button wire:click="delete({{ $trx->id }})" wire:confirm="Hapus transaksi ini?" class="p-2 text-slate-300 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <p class="text-sm text-slate-400 italic font-medium">Belum ada transaksi pada periode ini</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($transactions->hasPages())
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        setupCashflowChart(@json($chartMap));
    });

    document.addEventListener('livewire:navigated', () => {
        setupCashflowChart(@json($chartMap));
    });

    // Re-render chart setiap kali Livewire update DOM
    Livewire.hook('morph.updated', ({ el }) => {
        if (el.id === 'cashflowChart') return;
        setupCashflowChart(@json($chartMap));
    });
</script>