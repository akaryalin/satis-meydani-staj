<?php

namespace App\Observers;

use App\Models\SpamLog;
use App\Services\SpamFilterService;
use Illuminate\Database\Eloquent\Model;

class MessageObserver
{
    /**
     * Mesaj/Soru İLK KEZ oluşturulurken çalışır.
     */
    public function creating(Model $model): void
    {
        $this->processSpam($model);
    }

    /**
     * Soruya CEVAP verildiğinde (güncellendiğinde) çalışır.
     */
    public function updating(Model $model): void
    {
        $this->processSpam($model);
    }

    /**
     * 🚀 Ana Filtreleme ve Sansür Motoru
     */
    private function processSpam(Model $model): void
    {
        $filterService = new SpamFilterService();

        // Kontrol edilecek olası metin sütunları (Tabloya göre değişir)
        $columnsToCheck = ['body', 'question', 'answer'];

        foreach ($columnsToCheck as $column) {
            // Eğer bu sütun modelde varsa ve İÇİ DOLUYSA (değişmişse) kontrol et
            if ($model->isDirty($column) && !empty($model->$column)) {
                
                $originalText = $model->$column;
                $reason = $filterService->detectSpam($originalText);

                if ($reason) {
                    // Zabıta Defterine Kaydet
                    SpamLog::create([
                        'user_id' => auth()->id() ?? $model->user_id, // Yazan kişinin ID'si
                        'model_type' => class_basename($model), // 'Message' veya 'Question'
                        'model_id' => $model->id,
                        'reason' => $reason,
                        'original_text' => $originalText
                    ]);
                }

                // Veritabanına kaydetmeden önce metni sansürle
                $model->$column = $filterService->censorText($originalText);
            }
        }
    }
}