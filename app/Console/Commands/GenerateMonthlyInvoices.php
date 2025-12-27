<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    /**
     * 
     *
     * @var string
     */
    protected $signature = 'invoices:generate-monthly';

    /**
     * 
     *
     * @var string
     */
    protected $description = 'إنشاء فواتير شهرية تلقائية للعقود النشطة';

    /**
     * 
     *
     * @return int
     */
    public function handle()
    {
        $this->info(' بدء إنشاء الفواتير الشهرية التلقائية...');
        $this->line('----------------------------------------');
        
      
        $now = now();
        $currentMonth = $now->month;
        $currentYear = $now->year;
        
        $this->info(" الشهر الحالي: {$currentMonth}/{$currentYear}");
        
        $contracts = Contract::where('status', 'نشط')
            ->where('end_date', '>', $now)
            ->with(['user', 'property'])
            ->get();
        
        $this->info(" عدد العقود النشطة: " . $contracts->count());
        
        $createdCount = 0;
        $skippedCount = 0;
        
        foreach ($contracts as $contract) {
            $this->line(" ");
            $this->line(" معالجة العقد #{$contract->id}:");
            $this->line("   - العقار: {$contract->property->title }");
            $this->line("   - المستأجر: {$contract->user->name}");
            $this->line("   - الإيجار الشهري: {$contract->monthly_rent}$");
            
            
            $contractStart = Carbon::parse($contract->start_date);
            $contractEnd = Carbon::parse($contract->end_date);
            
            if ($now->lt($contractStart)) {
                $this->line("    العقد لم يبدأ بعد (يبدأ: {$contractStart->format('Y-m-d')})");
                $skippedCount++;
                continue;
            }
            
            
            $thisMonthInvoice = $contract->invoices()
                ->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->first();
            
            if ($thisMonthInvoice) {
                $this->line("   لديه فاتورة لهذا الشهر بالفعل");
                $this->line("     فاتورة #{$thisMonthInvoice->invoice_number} - {$thisMonthInvoice->amount}$");
                $skippedCount++;
            } else {
                try {
                    
                    $invoice = Invoice::create([
                        'contract_id' => $contract->id,
                        'user_id' => $contract->user_id,
                        'invoice_number' => 'INV-' . $now->format('Ym') . '-' . str_pad($contract->id, 4, '0', STR_PAD_LEFT),
                        'amount' => $contract->monthly_rent,
                        'due_date' => $now->copy()->addMonth(),
                        'status' => 'غير_مدفوعة',
                        'description' => 'فاتورة إيجار شهر ' . $now->translatedFormat('F Y') . 
                                       ' - عقار: ' . ($contract->property->title ?? 'غير محدد'),
                    ]);
                    
                    $this->line("    تم إنشاء فاتورة جديدة:");
                    $this->line("     رقم الفاتورة: {$invoice->invoice_number}");
                    $this->line("     المبلغ: {$invoice->invoice_amount}$");
                    $this->line("     تاريخ الاستحقاق: {$invoice->invoice_due_date}");
                    
                   
                    Log::info("فاتورة شهرية منشأة تلقائياً", [
                        'contract_id' => $contract->id,
                        'invoice_id' => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'amount' => $invoice->amount,
                        'month' => $now->format('Y-m'),
                    ]);
                    
                    $createdCount++;
                    
                } catch (\Exception $e) {
                    $this->error("    خطأ في إنشاء الفاتورة: " . $e->getMessage());
                    Log::error("فشل إنشاء فاتورة للعقد #{$contract->id}", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }
        }
        
        $this->line(" ");
        $this->line("========================================");
        
        if ($createdCount > 0) {
            $this->info(" **تم إنشاء {$createdCount} فاتورة جديدة**");
        } else {
            $this->info(" لا توجد فواتير جديدة لإنشائها");
        }
        
        $this->info(" **تم تخطي {$skippedCount} عقد**");
        
        $totalProcessed = $createdCount + $skippedCount;
        $this->info(" **المجموع: {$totalProcessed} عقد معالج**");
        
        $this->line(" ");
        $this->info(" المرة القادمة: يوم 1 من الشهر القادم الساعة 00:00");
        
        return 0;
    }
}